<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';

    protected $fillable = ['nom', 'email', 'sujet', 'contenu', 'date_envoi', 'lu'];

    protected $casts = [
        'date_envoi' => 'datetime',
        'lu' => 'boolean',
    ];
}
