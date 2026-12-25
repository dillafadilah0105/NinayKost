<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomOccupant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    // Pemilik riwayat hunian
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Kamar yang ditempati
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
