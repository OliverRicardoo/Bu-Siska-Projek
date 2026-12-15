<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BotanicalCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'typical_care',
        'shipping_note',
    ];

    public function plantAnalyses(): HasMany
    {
        return $this->hasMany(PlantAnalysis::class, 'category_id');
    }
}
