<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;

class Project extends Model
{
    protected $table = 'projets';

    protected $fillable = [
        'nom',
        'description',
        'budget',
        'deadline'
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'projet_id');
    }
}
