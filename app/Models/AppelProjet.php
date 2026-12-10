<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AppelProjet extends Model
{
    // Nom de table explicite : Laravel devinerait « appel_projets »
    protected $table = 'appels_projets';

    protected $fillable = [
        'titre', 'description', 'date_ouverture', 'date_limite', 'statut', 'direction_id',
    ];

    protected $casts = [
        'date_ouverture' => 'date',
        'date_limite' => 'date',
    ];

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class, 'appel_projet_id');
    }

    public function scopeOuverts(Builder $query): Builder
    {
        return $query->where('statut', 'ouvert')->orderBy('date_limite');
    }
}
