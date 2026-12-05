<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @method void sendPasswordResetNotification(string $token)
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'email_otp_code',
        'email_otp_expires_at',
        'last_seen_registrations_at',
        'password',
        'role',
        'google_id',
        'pengalaman',
        'portofolio',
        'cv_path',
        'foto_profil',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_otp_code',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_otp_expires_at' => 'datetime',
            'last_seen_registrations_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Tentukan apakah akun dikecualikan dari kewajiban verifikasi email.
     */
    public function isEmailVerificationExempt(): bool
    {
        return strtolower((string) $this->email) === 'admin@skillconnect.com';
    }

    /**
     * Anggap akun yang dikecualikan selalu terverifikasi meskipun email_verified_at bernilai null.
     */
    public function hasVerifiedEmail(): bool
    {
        if ($this->isEmailVerificationExempt()) {
            return true;
        }

        return parent::hasVerifiedEmail();
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'user_skill')
            ->withPivot('id', 'tingkat_keahlian')
            ->withTimestamps();
    }

    public function createdProjects()
    {
        return $this->hasMany(Project::class, 'creator_id');
    }

    public function joinedProjects()
    {
        return $this->belongsToMany(Project::class, 'project_member')
            ->withPivot('id', 'peran', 'nominal_fee', 'status_keanggotaan', 'nilai_evaluasi', 'catatan_evaluasi')
            ->withTimestamps();
    }

    public function getVerifiedProjects()
    {
        return $this->joinedProjects()
            ->where('projects.status_project', 'Selesai')
            ->wherePivot('status_keanggotaan', 'Diterima')
            ->get();
    }
}
