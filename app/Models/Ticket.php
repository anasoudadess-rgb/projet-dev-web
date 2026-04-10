<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;

class Ticket extends Model
{
    protected $table = 'tickets';

    protected $fillable = [
        'titre',
        'description',
        'priorite',
        'statut',
        'projet_id',
        'temps_estime',
        'temps_passe'
    ];

    public function projet()
    {
        return $this->belongsTo(Project::class, 'projet_id');
    }
}
