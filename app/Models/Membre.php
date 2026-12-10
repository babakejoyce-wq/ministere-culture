<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membre extends Model
{
    protected $table = 'membres';

    protected $fillable = ['nom', 'fonction', 'photo', 'direction_id'];

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }
}
