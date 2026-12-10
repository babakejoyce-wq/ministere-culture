<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidature extends Model
{
    protected $table = 'candidatures';

    protected $fillable = [
        'nom_candidat', 'email', 'telephone', 'titre_projet',
        'description', 'fichier', 'date_depot', 'statut', 'appel_projet_id',
    ];

    protected $casts = [
        'date_depot' => 'datetime',
    ];

    public function appelProjet(): BelongsTo
    {
        return $this->belongsTo(AppelProjet::class, 'appel_projet_id');
    }
}
