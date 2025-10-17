<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'nom_plat',
        'description',
        'prix',
        'categorie',
        'image',
        'id_gerant',
        'disponible'
    ];

    public $timestamps = true;

    /**
     * 🔗 Relation : un menu appartient à un gérant
     */
    public function gerant()
    {
        return $this->belongsTo(Utilisateur::class, 'id_gerant' , 'id_utilisateur');
    }



public function produits()
{
    return $this->hasMany(Product::class, 'id_menu', 'id_menu');
}


}