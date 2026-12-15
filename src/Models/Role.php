<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    public $timestamps = false;
    protected $fillable = ['code', 'nom'];

    public const CHARGE_DE_PRODUCTION = 'charge-production';
    public const CHEF_D_ATELIER = 'chef-atelier';
    public const PERSONNEL_ATELIER = 'personnel-atelier';
    public const CHARGE_D_AFFAIRE = 'charge-affaire';

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'role_id');
    }
}
