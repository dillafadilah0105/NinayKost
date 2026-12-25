<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'floor',
        'price',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    // Seluruh riwayat penghuni kamar
    public function occupants(): HasMany
    {
        return $this->hasMany(RoomOccupant::class);
    }

    // Riwayat laporan yang berkaitan dengan kamar
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // Hanya penghuni dengan status aktif
    public function activeOccupants(): HasMany
    {
        return $this->occupants()->where('status', 'active');
    }
}
