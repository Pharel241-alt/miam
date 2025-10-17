<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
    use HasFactory;

    protected $table = 'utilisateur'; // 👈 pas 'users'
    protected $primaryKey = 'id_utilisateur'; // 👈 pas 'id'
    public $timestamps = false; // si ta table n’a pas created_at / updated_at

    protected $fillable = [
        'nom',
        'email',
        'mot_de_passe_hash',
        'type_utilisateur',
        'statut_compte',
        'date_inscription',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];
}
