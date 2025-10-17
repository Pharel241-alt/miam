<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
  public function produits()
{
    return $this->hasMany(Product::class, 'id_categorie', 'id');
}


}

