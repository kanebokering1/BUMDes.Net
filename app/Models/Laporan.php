<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    use SoftDeletes;

    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    public $incrementing = true;

    protected $fillable = [
        'judul',
        'tipe_laporan',
        'periode_mulai',
        'periode_selesai',
        'tahun',
        'bulan',
        'total_pendapatan',
        'total_tagihan',
        'total_terbayar',
        'total_transaksi',
        'jumlah_pelanggan_aktif',
        'jumlah_pelanggan_baru',
        'data_detail',
        'dibuat_oleh',
        'tanggal_dibuat',
    ];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'tahun' => 'integer',
            'bulan' => 'integer',
            'total_pendapatan' => 'decimal:2',
            'total_tagihan' => 'decimal:2',
            'total_terbayar' => 'decimal:2',
            'total_transaksi' => 'integer',
            'jumlah_pelanggan_aktif' => 'integer',
            'jumlah_pelanggan_baru' => 'integer',
            'data_detail' => 'array',
            'tanggal_dibuat' => 'datetime',
        ];
    }

    /**
     * Get tipe laporan options
     */
    public static function getTipeLaporanOptions(): array
    {
        return [
            'harian' => 'Harian',
            'mingguan' => 'Mingguan',
            'bulanan' => 'Bulanan',
            'tahunan' => 'Tahunan',
            'custom' => 'Custom',
        ];
    }

    /**
     * Relationships
     */
    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh', 'id');
    }
}

