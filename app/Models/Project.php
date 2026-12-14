<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id',
        'judul_project',
        'deskripsi',
        'kategori',
        'posisi_dibutuhkan',
        'budget',
        'max_members',
        'github_url',
        'figma_url',
        'demo_url',
        'docs_url',
        'status_project',
        'selesai_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'posisi_dibutuhkan' => 'array',
            'selesai_at' => 'datetime',
        ];
    }

    /**
     * Daftar pilihan peran standar untuk anggota tim proyek.
     *
     * @return array<int, string>
     */
    public static function defaultRolePresets(): array
    {
        return [
            'UI/UX Designer',
            'Frontend Developer',
            'Backend Developer',
            'Fullstack Developer',
            'Mobile Developer',
            'QA Tester',
            'Data Analyst',
            'System Analyst',
            'DevOps Engineer',
            'Graphic Designer',
            'Content Writer',
            'Digital Marketer',
        ];
    }

    /**
     * Memeriksa apakah nama peran dilarang karena menyerupai peran Leader/Creator/Admin.
     */
    public static function isForbiddenRoleName(string $role): bool
    {
        $trimmed = trim($role);
        if ($trimmed === '') {
            return true;
        }

        if (preg_match('/\b(leader|creator|owner|admin|administrator|ketua|pemilik|superadmin)\b/i', $trimmed) === 1) {
            return true;
        }

        $lower = mb_strtolower($trimmed);

        return str_contains($lower, 'project creator') || str_contains($lower, 'pembuat proyek');
    }

    /**
     * Membersihkan, menduplikasi-hapus, dan menyaring daftar posisi agar aman dari peran terlarang.
     *
     * @param  array<int, mixed>  $positions
     * @return array<int, string>
     */
    public static function sanitizePositions(array $positions): array
    {
        $clean = [];
        $seen = [];

        foreach ($positions as $item) {
            if (! is_string($item)) {
                continue;
            }

            $normalized = preg_replace('/\s+/', ' ', trim($item)) ?? '';
            if (mb_strlen($normalized) < 2 || mb_strlen($normalized) > 80) {
                continue;
            }

            if (self::isForbiddenRoleName($normalized)) {
                continue;
            }

            $key = mb_strtolower($normalized);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $clean[] = $normalized;
        }

        return $clean;
    }

    /**
     * Mengambil daftar posisi yang sah dipilih oleh pelamar pada proyek ini.
     *
     * @return array<int, string>
     */
    public function getAllowedPositions(): array
    {
        if (is_array($this->posisi_dibutuhkan)) {
            $structured = self::sanitizePositions($this->posisi_dibutuhkan);
            if ($structured !== []) {
                return $structured;
            }
        }

        if (preg_match('/\[Posisi Dibutuhkan:\s*(.+?)\]/i', (string) $this->deskripsi, $matches) === 1) {
            $parts = preg_split('/\s*[,;|]+\s*/', $matches[1]) ?: [];
            $parsed = self::sanitizePositions($parts);
            if ($parsed !== []) {
                return $parsed;
            }
        }

        return self::defaultRolePresets();
    }

    /**
     * Mengembalikan kuota maksimal anggota tim efektif (default 3 jika belum disetel).
     */
    public function effectiveMaxMembers(): int
    {
        return max(1, (int) ($this->max_members ?? 3));
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'project_skill')
            ->withTimestamps();
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'project_member')
            ->withPivot('id', 'peran', 'nominal_fee', 'status_keanggotaan', 'nilai_evaluasi')
            ->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function messages()
    {
        return $this->hasMany(ProjectMessage::class)->orderBy('created_at', 'asc');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function latestTransaction()
    {
        return $this->hasOne(Transaction::class)->latestOfMany();
    }

    /**
     * Menghitung statistik tugas proyek berdasarkan status task.
     *
     * @return array<string, int|float>
     */
    public function getTaskStatistics(): array
    {
        $total = $this->tasks()->count();
        $done = $this->tasks()->where('status_task', 'Selesai')->count();
        $inProgress = $this->tasks()->where('status_task', 'Sedang Dikerjakan')->count();
        $todo = $this->tasks()->where('status_task', 'Belum Dikerjakan')->count();
        $review = $this->tasks()->where('status_task', 'Menunggu Review')->count();
        $percentage = $total > 0 ? round(($done / $total) * 100, 1) : 0.0;

        return [
            'total' => $total,
            'done' => $done,
            'in_progress' => $inProgress,
            'todo' => $todo,
            'review' => $review,
            'percentage' => $percentage,
        ];
    }

    /**
     * Menghitung persentase progres proyek berdasarkan task yang selesai.
     */
    public function calculateProgress(): float
    {
        $total = $this->tasks()->count();
        if ($total === 0) {
            return 0.0;
        }

        $done = $this->tasks()->where('status_task', 'Selesai')->count();

        return round(($done / $total) * 100, 1);
    }
}
