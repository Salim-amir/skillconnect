<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class UserDeletionService
{
    /**
     * Menghitung jumlah proyek milik pengguna yang belum selesai namun pembayarannya sudah lunas.
     */
    public function countActivePaidCreatedProjects(User $user): int
    {
        return DB::table('projects')
            ->where('creator_id', $user->id)
            ->where('status_project', '!=', 'Selesai')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('transactions')
                    ->whereColumn('transactions.project_id', 'projects.id')
                    ->where('transactions.status_pembayaran', 'lunas');
            })
            ->count();
    }

    /**
     * Menghapus akun pengguna beserta seluruh data proyek dan keanggotaan tim secara atomik.
     *
     * @return array{deleted_projects: int, removed_memberships: int, reassigned_tasks: int}
     */
    public function delete(User $user): array
    {
        if (strtolower((string) $user->role) === 'admin') {
            throw new RuntimeException('Akun dengan status Administrator tidak dapat dihapus.');
        }

        $activePaidProjectsCount = $this->countActivePaidCreatedProjects($user);
        if ($activePaidProjectsCount > 0) {
            throw new RuntimeException(
                "Akun ini tidak dapat dihapus karena memiliki {$activePaidProjectsCount} proyek aktif yang sudah dibayar lunas dan belum selesai (sistem belum memiliki fitur refund)."
            );
        }

        $filesToDelete = [];
        $summary = [
            'deleted_projects' => 0,
            'removed_memberships' => 0,
            'reassigned_tasks' => 0,
        ];

        DB::transaction(function () use ($user, &$filesToDelete, &$summary): void {
            if (! empty($user->foto_profil)) {
                $filesToDelete[] = $user->foto_profil;
            }

            $ownedProjectIds = DB::table('projects')
                ->where('creator_id', $user->id)
                ->pluck('id')
                ->all();

            $summary['deleted_projects'] = count($ownedProjectIds);

            if (! empty($ownedProjectIds)) {
                $ownedTaskIds = DB::table('tasks')
                    ->whereIn('project_id', $ownedProjectIds)
                    ->pluck('id')
                    ->all();

                $proofPaths = DB::table('tasks')
                    ->whereIn('project_id', $ownedProjectIds)
                    ->whereNotNull('bukti_kerja')
                    ->pluck('bukti_kerja')
                    ->all();

                foreach ($proofPaths as $proofPath) {
                    if (is_string($proofPath) && $proofPath !== '' && ! preg_match('/^https?:\/\//i', $proofPath)) {
                        $filesToDelete[] = ltrim($proofPath, '/');
                    }
                }

                if (! empty($ownedTaskIds)) {
                    DB::table('task_comments')->whereIn('task_id', $ownedTaskIds)->delete();
                    DB::table('task_status_histories')->whereIn('task_id', $ownedTaskIds)->delete();
                    DB::table('tasks')->whereIn('id', $ownedTaskIds)->delete();
                }

                DB::table('project_messages')->whereIn('project_id', $ownedProjectIds)->delete();
                DB::table('project_skill')->whereIn('project_id', $ownedProjectIds)->delete();
                DB::table('project_member')->whereIn('project_id', $ownedProjectIds)->delete();
                DB::table('transactions')->whereIn('project_id', $ownedProjectIds)->delete();
                DB::table('projects')->whereIn('id', $ownedProjectIds)->delete();
            }

            // Alihkan task milik pengguna pada proyek Creator lain ke creator_id proyek masing-masing
            $externalTasks = DB::table('tasks')
                ->join('projects', 'tasks.project_id', '=', 'projects.id')
                ->where('tasks.user_id', $user->id)
                ->select('tasks.id as task_id', 'projects.creator_id as project_creator_id')
                ->get();

            foreach ($externalTasks as $task) {
                DB::table('tasks')
                    ->where('id', $task->task_id)
                    ->update(['user_id' => $task->project_creator_id]);
                $summary['reassigned_tasks']++;
            }

            // Hapus keanggotaan user pada tim proyek lain
            $summary['removed_memberships'] = DB::table('project_member')
                ->where('user_id', $user->id)
                ->delete();

            // Bersihkan data relasi personal, sesi login, dan token Sanctum
            DB::table('user_skill')->where('user_id', $user->id)->delete();
            DB::table('task_comments')->where('user_id', $user->id)->delete();
            DB::table('task_status_histories')->where('user_id', $user->id)->delete();
            DB::table('project_messages')->where('user_id', $user->id)->delete();
            DB::table('transactions')->where('user_id', $user->id)->delete();
            DB::table('feedback')->where('user_id', $user->id)->delete();
            DB::table('system_logs')->where('user_id', $user->id)->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();

            if (method_exists($user, 'tokens')) {
                $user->tokens()->delete();
            }

            $user->delete();
        });

        // Hapus file fisik setelah transaksi DB berhasil commit
        $uniqueFiles = array_values(array_unique(array_filter($filesToDelete)));
        foreach ($uniqueFiles as $path) {
            Storage::disk('public')->delete($path);
        }

        return $summary;
    }
}
