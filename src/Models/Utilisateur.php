<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    protected $table = 'utilisateurs';
    protected $hidden = ['password_hash'];
    protected $fillable = ['nom', 'password_hash', 'prenom', 'identifiant'];
}