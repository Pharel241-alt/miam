<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // 🔹 Indique explicitement le schéma en minuscules
    protected $table = 'mm.utilisateur';
    protected $primaryKey = 'id_utilisateur';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'type_utilisateur',
        'statut_compte',
        'date_inscription',
        'mot_de_passe_hash',
    ];

    protected $hidden = [
        'mot_de_passe_hash',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->mot_de_passe_hash;
    }
}
