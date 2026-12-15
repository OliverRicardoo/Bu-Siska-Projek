<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalysisNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_analysis_id',
        'user_id',
        'author_name',
        'note_type',
        'body',
    ];

    public function plantAnalysis(): BelongsTo
    {
        return $this->belongsTo(PlantAnalysis::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getNoteTypeLabelAttribute(): string
    {
        return match ($this->note_type) {
            'sourcing' => 'Catatan Supplier',
            'warning' => 'Peringatan Risiko',
            'approval' => 'Keputusan Tim',
            default => 'Review Analis',
        };
    }
}
