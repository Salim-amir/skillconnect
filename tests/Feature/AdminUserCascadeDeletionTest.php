<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserCascadeDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_delete_creator_with_active_paid_project(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $creator = User::factory()->create(['role' => 'creator']);

        $project = Project::create([
            'creator_id' => $creator->id,
            'judul_project' => 'Proyek Escrow Aktif',
            'deskripsi' => 'Masih berjalan dengan pembayaran lunas',
            'kategori' => 'Web Development',
            'budget' => 1500000,
            'max_members' => 3,
            'status_project' => 'Berjalan',
        ]);

        $transaction = Transaction::create([
            'project_id' => $project->id,
            'user_id' => $creator->id,
            'jumlah_fee' => 1500000,
            'status_pembayaran' => 'lunas',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $creator->id));

        $response->assertRedirect(route('admin.pengguna'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $creator->id]);
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
        $this->assertDatabaseHas('transactions', ['id' => $transaction->id]);
    }

    public function test_admin_can_delete_creator_with_completed_paid_project(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $creator = User::factory()->create(['role' => 'creator']);
        $member = User::factory()->create(['role' => 'member']);

        $project = Project::create([
            'creator_id' => $creator->id,
            'judul_project' => 'Proyek Sudah Selesai',
            'deskripsi' => 'Sudah selesai dan lunas',
            'kategori' => 'Web Development',
            'budget' => 1200000,
            'max_members' => 3,
            'status_project' => 'Selesai',
            'selesai_at' => now(),
        ]);

        $project->members()->attach($member->id, [
            'peran' => 'Backend Developer',
            'nominal_fee' => 1200000,
            'status_keanggotaan' => 'Diterima',
        ]);

        $transaction = Transaction::create([
            'project_id' => $project->id,
            'user_id' => $creator->id,
            'jumlah_fee' => 1200000,
            'status_pembayaran' => 'lunas',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $creator->id));

        $response->assertRedirect(route('admin.pengguna'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $creator->id]);
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
        $this->assertDatabaseMissing('project_member', ['project_id' => $project->id]);
        $this->assertDatabaseHas('users', ['id' => $member->id]);
    }

    public function test_deleting_unpaid_creator_cascades_owned_projects_and_files(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto-profil/creator.jpg', 'avatar');
        Storage::disk('public')->put('bukti-kerja/task-proof.png', 'proof');

        $admin = User::factory()->create(['role' => 'admin']);
        $creator = User::factory()->create([
            'role' => 'creator',
            'foto_profil' => 'foto-profil/creator.jpg',
        ]);
        $otherCreator = User::factory()->create(['role' => 'creator']);
        $member = User::factory()->create(['role' => 'member']);

        $unpaidProject = Project::create([
            'creator_id' => $creator->id,
            'judul_project' => 'Proyek Belum Dibayar',
            'deskripsi' => 'Belum lunas',
            'kategori' => 'UI/UX',
            'budget' => 500000,
            'max_members' => 2,
            'status_project' => 'Mencari Tim',
        ]);

        $otherProject = Project::create([
            'creator_id' => $otherCreator->id,
            'judul_project' => 'Proyek Creator Lain',
            'deskripsi' => 'Tetap aman',
            'kategori' => 'Web Development',
            'budget' => 900000,
            'max_members' => 2,
            'status_project' => 'Mencari Tim',
        ]);

        $unpaidProject->members()->attach($member->id, [
            'peran' => 'UI/UX Designer',
            'nominal_fee' => 500000,
            'status_keanggotaan' => 'Diterima',
        ]);

        $task = Task::create([
            'project_id' => $unpaidProject->id,
            'user_id' => $member->id,
            'nama_task' => 'Buat Wireframe',
            'deadline' => now()->addDays(5)->toDateString(),
            'status_task' => 'Sedang Dikerjakan',
            'bukti_kerja' => 'bukti-kerja/task-proof.png',
        ]);

        DB::table('task_comments')->insert([
            'task_id' => $task->id,
            'user_id' => $creator->id,
            'komentar' => 'Komentar awal',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('project_messages')->insert([
            'project_id' => $unpaidProject->id,
            'user_id' => $creator->id,
            'pesan' => 'Halo tim',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('transactions')->insert([
            'project_id' => $unpaidProject->id,
            'user_id' => $creator->id,
            'jumlah_fee' => 500000,
            'status_pembayaran' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('sessions')->insert([
            'id' => 'creator-session-1',
            'user_id' => $creator->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => 'test',
            'last_activity' => now()->timestamp,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $creator->id));

        $response->assertRedirect(route('admin.pengguna'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $creator->id]);
        $this->assertDatabaseMissing('projects', ['id' => $unpaidProject->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
        $this->assertDatabaseMissing('task_comments', ['task_id' => $task->id]);
        $this->assertDatabaseMissing('project_messages', ['project_id' => $unpaidProject->id]);
        $this->assertDatabaseMissing('project_member', ['project_id' => $unpaidProject->id]);
        $this->assertDatabaseMissing('transactions', ['project_id' => $unpaidProject->id]);
        $this->assertDatabaseMissing('sessions', ['user_id' => $creator->id]);
        $this->assertDatabaseHas('projects', ['id' => $otherProject->id]);
        $this->assertDatabaseHas('users', ['id' => $member->id]);
        Storage::disk('public')->assertMissing('foto-profil/creator.jpg');
        Storage::disk('public')->assertMissing('bukti-kerja/task-proof.png');
    }

    public function test_deleting_member_removes_team_membership_and_reassigns_tasks_to_creator(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $creator = User::factory()->create(['role' => 'creator']);
        $member = User::factory()->create(['role' => 'member']);

        $project = Project::create([
            'creator_id' => $creator->id,
            'judul_project' => 'Proyek Tim Kolaborasi',
            'deskripsi' => 'Task member harus dialihkan ke creator',
            'kategori' => 'Web Development',
            'budget' => 1000000,
            'max_members' => 3,
            'status_project' => 'Berjalan',
        ]);

        $project->members()->attach($member->id, [
            'peran' => 'Frontend Developer',
            'nominal_fee' => 500000,
            'status_keanggotaan' => 'Diterima',
        ]);

        $task = Task::create([
            'project_id' => $project->id,
            'user_id' => $member->id,
            'nama_task' => 'Slice Halaman Dashboard',
            'deadline' => now()->addDays(7)->toDateString(),
            'status_task' => 'Sedang Dikerjakan',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $member->id));

        $response->assertRedirect(route('admin.pengguna'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
        $this->assertDatabaseMissing('project_member', [
            'project_id' => $project->id,
            'user_id' => $member->id,
        ]);
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'project_id' => $project->id,
            'user_id' => $creator->id,
        ]);
    }

    public function test_admin_accounts_are_protected_from_deletion(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $selfDeleteResponse = $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $admin->id));
        $selfDeleteResponse->assertRedirect(route('admin.pengguna'));
        $selfDeleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $otherAdminResponse = $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $otherAdmin->id));
        $otherAdminResponse->assertRedirect(route('admin.pengguna'));
        $otherAdminResponse->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }
}
