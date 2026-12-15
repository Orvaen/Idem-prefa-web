<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affaire extends Model
{
    protected $table = 'affaires';
    protected $fillable = ['nom', 'charge_affaire_id'];

    public function chargeAffaire()
    {
        return $this->belongsTo(Utilisateur::class, 'charge_affaire_id');
    }
}
