<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketInternet extends Model
{
    use SoftDeletes;

    protected $table = 'paket_internet';
    protected $primaryKey = 'id_paket';
    public $incrementing = true;

    protected $fillable = [
        'nama_paket',
        'kecepatan_mbps',
        'kecepatan_label',
        'kuota_gb',
        'harga',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kecepatan_mbps' => 'integer',
            'kuota_gb' => 'integer',
            'harga' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relationships
     */
    public function langganan(): HasMany
    {
        return $this->hasMany(Langganan::class, 'id_paket', 'id_paket');
    }

    /**
     * Scope for active packages
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Format harga to Rupiah
     */
    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}

