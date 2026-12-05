<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'kategori',
        'pesan',
        'halaman',
        'status',
        'catatan_admin',
    ];

    /**
     * Pengguna pengirim masukan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
