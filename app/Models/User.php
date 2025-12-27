<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'jabatan',
        'no_hp',
        'alamat',
        'foto',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get all roles/jabatan
     */
    public static function getJabatanOptions(): array
    {
        return [
            'admin' => 'Admin',
            'manajer' => 'Manajer',
            'keuangan' => 'Keuangan',
            'operasional' => 'Operasional',
            'customer_service' => 'Customer Service',
        ];
    }

    /**
     * Check if user has specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->jabatan === $role;
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->jabatan, $roles);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->jabatan === 'admin';
    }

    /**
     * Relationships
     */
    public function langgananDibuat(): HasMany
    {
        return $this->hasMany(Langganan::class, 'created_by', 'id');
    }

    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'verified_by', 'id');
    }

    public function laporanDibuat(): HasMany
    {
        return $this->hasMany(Laporan::class, 'dibuat_oleh', 'id');
    }

    public function aktivitasLog(): HasMany
    {
        return $this->hasMany(AktivitasLog::class, 'user_id', 'id');
    }
}
