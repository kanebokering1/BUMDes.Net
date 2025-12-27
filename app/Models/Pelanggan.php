<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use SoftDeletes;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    public $incrementing = true;

    protected $fillable = [
        'nama',
        'akun',
        'password',
        'alamat',
        'no_hp',
        'nik',
        'foto_ktp',
        'tanggal_daftar',
        'is_active',
        'status_verifikasi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'date',
            'is_active' => 'boolean',
            'status_verifikasi' => 'string',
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
    public function langganan(): HasMany
    {
        return $this->hasMany(Langganan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Get active subscription
     */
    public function langgananAktif()
    {
        return $this->langganan()->where('status', 'aktif')->first();
    }
}

