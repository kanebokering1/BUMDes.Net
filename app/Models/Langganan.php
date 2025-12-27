<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Langganan extends Model
{
    use SoftDeletes;

    protected $table = 'langganan';
    protected $primaryKey = 'id_langganan';
    public $incrementing = true;

    protected $fillable = [
        'id_pelanggan',
        'id_paket',
        'tanggal_order',
        'tanggal_mulai',
        'tanggal_berakhir',
        'status',
        'catatan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_order' => 'date',
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
            'status' => 'string',
        ];
    }

    /**
     * Get status options
     */
    public static function getStatusOptions(): array
    {
        return [
            'pending' => 'Pending',
            'aktif' => 'Aktif',
            'suspend' => 'Ditangguhkan',
            'expired' => 'Kadaluarsa',
            'batal' => 'Dibatalkan',
        ];
    }

    /**
     * Relationships
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketInternet::class, 'id_paket', 'id_paket');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'id_langganan', 'id_langganan');
    }

    /**
     * Scope for active subscriptions
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}

