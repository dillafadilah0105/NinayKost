<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'admin_id',
        'status',
        'technician_name',
        'notes',
        'estimated_cost',
        'scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
            'scheduled_at' => 'datetime',
        ];
    }

    // Laporan yang diperbarui
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    // Admin yang melakukan pembaruan
    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'admin_id'
        );
    }
}
