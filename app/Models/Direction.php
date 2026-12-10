<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Direction extends Model
{
    protected $table = 'directions';

    protected $fillable = ['nom', 'sigle', 'description'];

    public function membres(): HasMany
    {
        return $this->hasMany(Membre::class);
    }

    public function evenements(): HasMany
    {
        return $this->hasMany(Evenement::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function appelsProjets(): HasMany
    {
        return $this->hasMany(AppelProjet::class);
    }
}
