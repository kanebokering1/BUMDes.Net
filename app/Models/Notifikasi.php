<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notifikasi';
    public $incrementing = true;

    protected $fillable = [
        'id_pelanggan',
        'judul',
        'pesan',
        'tipe',
        'link',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    /**
     * Get tipe options
     */
    public static function getTipeOptions(): array
    {
        return [
            'info' => 'Informasi',
            'tagihan' => 'Tagihan',
            'pembayaran' => 'Pembayaran',
            'sistem' => 'Sistem',
            'peringatan' => 'Peringatan',
        ];
    }

    /**
     * Relationships
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Scope for unread notifications
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}

