<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    protected $table = 'utilisateurs';
    protected $hidden = ['password_hash'];
    protected $fillable = ['nom', 'password_hash', 'prenom', 'identifiant', 'role_id'];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /** Les affaires dont ce compte est le chargé d'affaire. */
    public function affaires()
    {
        return $this->hasMany(Affaire::class, 'charge_affaire_id');
    }

    /** Exemple : $utilisateur->est(Role::CHARGE_DE_PRODUCTION) */
    public function est(string $code): bool
    {
        return $this->role?->code === $code;
    }
}