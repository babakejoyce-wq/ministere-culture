<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Oeuvre extends Model
{
    protected $table = 'oeuvres';

    protected $fillable = ['titre', 'description', 'image', 'annee', 'artiste_id'];

    public function artiste(): BelongsTo
    {
        return $this->belongsTo(Artiste::class);
    }
}
