<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktivitasLog extends Model
{
    protected $table = 'aktivitas_log';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'user_id',
        'user_type',
        'aksi',
        'tabel',
        'id_record',
        'deskripsi',
        'data_lama',
        'data_baru',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'id_record' => 'integer',
            'data_lama' => 'array',
            'data_baru' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Log activity helper
     */
    public static function log(string $aksi, ?string $tabel = null, ?int $idRecord = null, ?string $deskripsi = null, array $dataLama = [], array $dataBaru = []): void
    {
        self::create([
            'user_id' => auth()->id(),
            'user_type' => 'staff',
            'aksi' => $aksi,
            'tabel' => $tabel,
            'id_record' => $idRecord,
            'deskripsi' => $deskripsi,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}

