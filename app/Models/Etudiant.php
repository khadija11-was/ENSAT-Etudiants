<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'cne',
        'nom',
        'prenom',
        'filiere',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
