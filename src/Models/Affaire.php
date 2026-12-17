<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affaire extends Model
{
    protected $table = 'affaires';
    protected $fillable = ['nom', 'charge_affaire_id'];
    protected $casts = ['validee_le' => 'datetime'];

    public function chargeAffaire()
    {
        return $this->belongsTo(Utilisateur::class, 'charge_affaire_id');
    }

    /** Le compte qui a validé l'affaire. */
    public function valideePar()
    {
        return $this->belongsTo(Utilisateur::class, 'validee_par_id');
    }

    public function estValidee(): bool
    {
        return $this->validee_le !== null;
    }
}
