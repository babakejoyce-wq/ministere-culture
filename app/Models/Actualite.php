<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Actualite extends Model
{
    protected $table = 'actualites';

    protected $fillable = [
        'titre', 'resume', 'contenu', 'image',
        'date_publication', 'statut', 'categorie_id', 'user_id',
    ];

    protected $casts = [
        'date_publication' => 'date',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Actualités visibles sur le site public
    public function scopePubliees(Builder $query): Builder
    {
        return $query->where('statut', 'publie')->orderByDesc('date_publication');
    }
}
