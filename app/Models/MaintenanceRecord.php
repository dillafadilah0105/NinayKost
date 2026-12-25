<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'admin_id',
        'category',
        'title',
        'description',
        'technician_name',
        'vendor_name',
        'maintenance_date',
        'cost',
        'receipt_path',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    // Laporan asal jika tersedia
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    // Admin yang mencatat perawatan
    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'admin_id'
        );
    }
}
