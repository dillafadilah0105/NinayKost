<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'user_id',
        'room_id',
        'title',
        'category',
        'urgency',
        'description',
        'photo_path',
        'status',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'closed_at' => 'datetime',
        ];
    }

    // Penghuni yang membuat laporan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Kamar yang berkaitan dengan laporan
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    // Seluruh riwayat tindak lanjut
    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class)
            ->orderBy('created_at');
    }

    // Riwayat perawatan dari laporan ini
    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }
}
