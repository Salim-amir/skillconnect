<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FeeCalculationService
{
    /**
     * Menghitung ringkasan Total Fee Diterima (Lunas) dan Fee Dalam Proses
     * berdasarkan status penyelesaian tugas, status proyek, dan status pembayaran.
     *
     * @return array{
     *     totalEarnedFee: float,
     *     pendingFee: float,
     *     totalInProgressTasks: int,
     *     completedInProgressTasks: int,
     *     monthlyFeeData: Collection
     * }
     */
    public function calculateForUser(User $user): array
    {
        // Untuk Creator, tampilkan ringkasan dana proyek yang sudah lunas vs masih dalam proses
        if ($user->role === 'creator') {
            return $this->calculateForCreator($user);
        }

        $selectColumns = [
            'project_member.project_id',
            'project_member.nominal_fee',
            'project_member.updated_at as member_updated_at',
            'projects.budget',
            'projects.status_project',
            'projects.updated_at as project_updated_at',
        ];

        if (Schema::hasColumn('projects', 'selesai_at')) {
            $selectColumns[] = 'projects.selesai_at';
        }

        $memberships = DB::table('project_member')
            ->join('projects', 'project_member.project_id', '=', 'projects.id')
            ->where('project_member.user_id', $user->id)
            ->where('project_member.peran', '!=', 'Project Creator / Leader')
            ->where('project_member.status_keanggotaan', 'Diterima')
            ->select($selectColumns)
            ->get();

        if ($memberships->isEmpty()) {
            return [
                'totalEarnedFee' => 0.0,
                'pendingFee' => 0.0,
                'totalInProgressTasks' => 0,
                'completedInProgressTasks' => 0,
                'monthlyFeeData' => collect(),
            ];
        }

        $projectIds = $memberships->pluck('project_id')->unique()->values();

        // Jumlah anggota diterima (non-creator) per proyek untuk fallback pembagian budget
        $acceptedCounts = DB::table('project_member')
            ->whereIn('project_id', $projectIds)
            ->where('status_keanggotaan', 'Diterima')
            ->where('peran', '!=', 'Project Creator / Leader')
            ->selectRaw('project_id, COUNT(*) as total')
            ->groupBy('project_id')
            ->pluck('total', 'project_id');

        $tasksByProject = DB::table('tasks')
            ->whereIn('project_id', $projectIds)
            ->get()
            ->groupBy('project_id');

        // Proyek yang memiliki transaksi escrow/pembayaran lunas (tidak hanya termin task user lain)
        $paidEscrowProjectIds = DB::table('transactions')
            ->whereIn('project_id', $projectIds)
            ->where('status_pembayaran', 'lunas')
            ->where(function ($q) {
                $q->whereNull('order_id')
                    ->orWhere('order_id', 'not like', 'PAYOUT-TASK-%');
            })
            ->pluck('project_id')
            ->unique()
            ->flip();

        // Pembayaran termin task yang langsung lunas untuk user ini per proyek
        $directTaskPayoutsByProject = DB::table('transactions')
            ->whereIn('project_id', $projectIds)
            ->where('user_id', $user->id)
            ->where('status_pembayaran', 'lunas')
            ->where('order_id', 'like', 'PAYOUT-TASK-%')
            ->selectRaw('project_id, SUM(jumlah_fee) as total')
            ->groupBy('project_id')
            ->pluck('total', 'project_id');

        $totalEarnedFee = 0.0;
        $pendingFee = 0.0;
        $totalInProgressTasks = 0;
        $completedInProgressTasks = 0;
        $monthlyTotals = [];

        foreach ($memberships as $m) {
            $projectId = $m->project_id;
            $budget = (float) ($m->budget ?? 0);
            $rawNominal = (float) ($m->nominal_fee ?? 0);
            $acceptedCount = max(1, (int) ($acceptedCounts[$projectId] ?? 1));

            // Gunakan nominal_fee jika valid (<= budget); jika 0 atau tidak wajar, bagi rata dari budget proyek
            $memberFee = ($rawNominal > 0 && ($budget <= 0 || $rawNominal <= $budget))
                ? $rawNominal
                : round($budget / $acceptedCount);

            $projectTasks = $tasksByProject->get($projectId, collect());
            $myTasks = $projectTasks->where('user_id', $user->id);
            $relevantTasks = $myTasks->isNotEmpty() ? $myTasks : $projectTasks;

            $totalTasks = $relevantTasks->count();
            $doneTasks = $relevantTasks->where('status_task', 'Selesai')->count();
            $hasUnfinishedTasks = $totalTasks > 0 && $doneTasks < $totalTasks;

            $isProjectCompleted = $m->status_project === 'Selesai';
            $isEscrowPaid = $paidEscrowProjectIds->has($projectId);
            $directPaid = (float) ($directTaskPayoutsByProject[$projectId] ?? 0);

            if ($isProjectCompleted && $isEscrowPaid && ! $hasUnfinishedTasks) {
                // Proyek selesai, seluruh tugas selesai, dan pembayaran escrow sudah lunas
                $earnedForProject = max($memberFee, $directPaid);
                $totalEarnedFee += $earnedForProject;

                $paidAt = $m->selesai_at ?? $m->project_updated_at ?? $m->member_updated_at;
                if ($paidAt) {
                    $dt = Carbon::parse($paidAt);
                    if ($dt->year === now()->year) {
                        $monthlyTotals[$dt->month] = ($monthlyTotals[$dt->month] ?? 0) + $earnedForProject;
                    }
                }

                continue;
            }

            // Hitung progres tugas untuk proyek yang belum selesai / belum lunas sepenuhnya
            $totalInProgressTasks += $totalTasks;
            $completedInProgressTasks += $doneTasks;

            // Total fee diterima hanya bertambah jika benar-benar ada payout termin lunas untuk tugas yang sudah selesai
            $earnedDirect = $doneTasks > 0 ? min($memberFee, $directPaid) : 0.0;
            $totalEarnedFee += $earnedDirect;

            if ($earnedDirect > 0 && $m->member_updated_at) {
                $dt = Carbon::parse($m->member_updated_at);
                if ($dt->year === now()->year) {
                    $monthlyTotals[$dt->month] = ($monthlyTotals[$dt->month] ?? 0) + $earnedDirect;
                }
            }

            // Fee Dalam Proses diperbarui berdasarkan progres penyelesaian tugas dan status pembayaran:
            // - Jika pembayaran escrow sudah lunas, seluruh sisa fee yang belum cair berada dalam proses hingga proyek & tugas tuntas.
            // - Jika belum lunas, fee dalam proses proporsional dengan progres tugas yang sudah selesai ($doneTasks / $totalTasks).
            $remainingProjectFee = max(0.0, $memberFee - $earnedDirect);
            if ($isEscrowPaid) {
                $pendingFee += $remainingProjectFee;
            } elseif ($totalTasks > 0 && $doneTasks > 0) {
                $progressRatio = $doneTasks / $totalTasks;
                $earnedByProgress = round($memberFee * $progressRatio);
                $pendingFee += max(0.0, $earnedByProgress - $earnedDirect);
            }
        }

        ksort($monthlyTotals);
        $monthlyFeeData = collect($monthlyTotals)->map(function ($total, $bulan) {
            return (object) ['bulan' => $bulan, 'total' => $total];
        })->values();

        return [
            'totalEarnedFee' => (float) $totalEarnedFee,
            'pendingFee' => (float) $pendingFee,
            'totalInProgressTasks' => $totalInProgressTasks,
            'completedInProgressTasks' => $completedInProgressTasks,
            'monthlyFeeData' => $monthlyFeeData,
        ];
    }

    /**
     * Ringkasan dana untuk Creator pada halaman Riwayat & Transaksi.
     */
    protected function calculateForCreator(User $user): array
    {
        $projects = DB::table('projects')
            ->where('creator_id', $user->id)
            ->select('id', 'budget', 'status_project', 'updated_at')
            ->get();

        if ($projects->isEmpty()) {
            return [
                'totalEarnedFee' => 0.0,
                'pendingFee' => 0.0,
                'totalInProgressTasks' => 0,
                'completedInProgressTasks' => 0,
                'monthlyFeeData' => collect(),
            ];
        }

        $projectIds = $projects->pluck('id');
        $paidByProject = DB::table('transactions')
            ->whereIn('project_id', $projectIds)
            ->where('status_pembayaran', 'lunas')
            ->selectRaw('project_id, SUM(jumlah_fee) as total')
            ->groupBy('project_id')
            ->pluck('total', 'project_id');

        $pendingByProject = DB::table('transactions')
            ->whereIn('project_id', $projectIds)
            ->where('status_pembayaran', 'pending')
            ->selectRaw('project_id, SUM(jumlah_fee) as total')
            ->groupBy('project_id')
            ->pluck('total', 'project_id');

        $totalTasks = DB::table('tasks')->whereIn('project_id', $projectIds)->count();
        $doneTasks = DB::table('tasks')->whereIn('project_id', $projectIds)->where('status_task', 'Selesai')->count();

        $totalSettled = 0.0;
        $totalInProcess = 0.0;

        foreach ($projects as $p) {
            $paid = (float) ($paidByProject[$p->id] ?? 0);
            $pending = (float) ($pendingByProject[$p->id] ?? 0);
            if ($p->status_project === 'Selesai' && $paid > 0) {
                $totalSettled += min((float) $p->budget, $paid);
            } else {
                $totalInProcess += $paid > 0 ? min((float) $p->budget, $paid) : min((float) $p->budget, $pending);
            }
        }

        return [
            'totalEarnedFee' => $totalSettled,
            'pendingFee' => $totalInProcess,
            'totalInProgressTasks' => $totalTasks,
            'completedInProgressTasks' => $doneTasks,
            'monthlyFeeData' => collect(),
        ];
    }
}
