<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $table = 'documents';

    protected $fillable = ['titre', 'type', 'fichier', 'date_publication', 'direction_id'];

    protected $casts = [
        'date_publication' => 'date',
    ];

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }
}
