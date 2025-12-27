<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use SoftDeletes;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $incrementing = true;

    protected $fillable = [
        'id_tagihan',
        'no_referensi',
        'metode_pembayaran',
        'bank_tujuan',
        'no_rekening',
        'nama_pengirim',
        'tanggal_pembayaran',
        'jumlah_bayar',
        'bukti_transfer',
        'status_verifikasi',
        'verified_by',
        'verified_at',
        'catatan_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembayaran' => 'datetime',
            'jumlah_bayar' => 'decimal:2',
            'status_verifikasi' => 'string',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Get metode pembayaran options
     */
    public static function getMetodePembayaranOptions(): array
    {
        return [
            'tunai' => 'Tunai',
            'transfer_bank' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'qris' => 'QRIS',
            'virtual_account' => 'Virtual Account',
        ];
    }

    /**
     * Get status verifikasi options
     */
    public static function getStatusVerifikasiOptions(): array
    {
        return [
            'pending' => 'Pending',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
        ];
    }

    /**
     * Relationships
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan', 'id_tagihan');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'id');
    }

    /**
     * Format jumlah bayar to Rupiah
     */
    public function getJumlahBayarFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah_bayar, 0, ',', '.');
    }
}

