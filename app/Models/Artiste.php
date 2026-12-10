<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artiste extends Model
{
    protected $table = 'artistes';

    protected $fillable = ['nom', 'discipline', 'biographie', 'photo'];

    public function oeuvres(): HasMany
    {
        return $this->hasMany(Oeuvre::class);
    }
}
