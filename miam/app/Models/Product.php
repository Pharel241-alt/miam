<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'id_menu',
        'id_categorie',
    ];

    /**
     * 🔹 Relation avec le menu
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }

    /**
     * 🔹 Relation avec la catégorie
     */
    public function categorie()
    {
        return $this->belongsTo(Category::class, 'id_categorie', 'id');
    }
}
