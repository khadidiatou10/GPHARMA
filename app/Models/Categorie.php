<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    // Les champs que l'on peut remplir en masse
    protected $fillable = ['nom', 'description'];

    // Une catégorie a plusieurs produits
    public function produits()
    {
        return $this->hasMany(Produit::class);
    }
}