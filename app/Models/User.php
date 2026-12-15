<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'specialty'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function plantAnalyses(): HasMany
    {
        return $this->hasMany(PlantAnalysis::class);
    }

    public function analysisNotes(): HasMany
    {
        return $this->hasMany(AnalysisNote::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'lead_analyst' => 'Lead Botanical Analyst',
            'sourcing_specialist' => 'Sourcing & Export Specialist',
            default => 'Market Researcher',
        };
    }
}
