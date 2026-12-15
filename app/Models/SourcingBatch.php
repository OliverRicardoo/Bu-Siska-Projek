<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SourcingBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_analysis_id',
        'user_id',
        'batch_code',
        'supplier_name',
        'target_qty',
        'agreed_unit_cost_idr',
        'status',
        'target_ship_date',
    ];

    protected function casts(): array
    {
        return [
            'target_ship_date' => 'date',
        ];
    }

    public function plantAnalysis(): BelongsTo
    {
        return $this->belongsTo(PlantAnalysis::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'quarantine' => 'Proses Karantina',
            'ready_export' => 'Siap Ekspor',
            'shipped' => 'Terkirim',
            default => 'Terjadwal',
        };
    }
}
