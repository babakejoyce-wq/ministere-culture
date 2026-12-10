<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evenement extends Model
{
    protected $table = 'evenements';

    protected $fillable = [
        'titre', 'description', 'lieu', 'date_debut', 'date_fin', 'image', 'direction_id',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    // Événements à venir, du plus proche au plus lointain
    public function scopeAVenir(Builder $query): Builder
    {
        return $query->where('date_debut', '>=', now())->orderBy('date_debut');
    }
}
