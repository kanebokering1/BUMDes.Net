<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    use SoftDeletes;

    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';
    public $incrementing = true;

    protected $fillable = [
        'id_langganan',
        'tahun',
        'bulan',
        'periode_label',
        'jumlah_tagihan',
        'denda',
        'tanggal_tagihan',
        'tanggal_jatuh_tempo',
        'status_pembayaran',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'bulan' => 'integer',
            'jumlah_tagihan' => 'decimal:2',
            'denda' => 'decimal:2',
            'tanggal_tagihan' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'status_pembayaran' => 'string',
        ];
    }

    /**
     * Get status pembayaran options
     */
    public static function getStatusPembayaranOptions(): array
    {
        return [
            'belum_bayar' => 'Belum Bayar',
            'dibayar_sebagian' => 'Dibayar Sebagian',
            'lunas' => 'Lunas',
            'kadaluarsa' => 'Kadaluarsa',
        ];
    }

    /**
     * Relationships
     */
    public function langganan(): BelongsTo
    {
        return $this->belongsTo(Langganan::class, 'id_langganan', 'id_langganan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_tagihan', 'id_tagihan');
    }

    /**
     * Get total tagihan (jumlah + denda)
     * Note: total_tagihan is a virtual column in database, but we provide accessor as fallback
     */
    public function getTotalTagihanAttribute(): float
    {
        return (float) $this->jumlah_tagihan + (float) $this->denda;
    }

    /**
     * Calculate total pembayaran yang sudah diverifikasi
     */
    public function getTotalPembayaranAttribute(): float
    {
        return (float) $this->pembayaran()->where('status_verifikasi', 'verified')->sum('jumlah_bayar');
    }

    /**
     * Check if tagihan is paid
     */
    public function isLunas(): bool
    {
        return $this->status_pembayaran === 'lunas' || $this->total_pembayaran >= $this->total_tagihan;
    }

    /**
     * Check if tagihan is overdue
     */
    public function isOverdue(): bool
    {
        return $this->tanggal_jatuh_tempo < now() && !$this->isLunas();
    }
}
