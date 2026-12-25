<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'phone',
        'photo_path',
        'kost_name',
        'address',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi data penghuni kamar.
     */
    public function roomOccupants(): HasMany
    {
        return $this->hasMany(RoomOccupant::class);
    }

    /**
     * Relasi laporan fasilitas.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Relasi riwayat tindak lanjut oleh Admin.
     */
    public function reportUpdates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class, 'admin_id');
    }

    /**
     * Relasi catatan perawatan oleh Admin.
     */
    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class, 'admin_id');
    }

    /**
     * Pemeriksaan role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }
}