<?php

namespace App\Models;
use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\CommandeProduit;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $guarded = [];

     public function categorie(){
        return $this->belongsTo(Categorie::class);
    }
     public function fournisseur(){
        return $this->belongsTo(Fournisseur::class);
    }

        public function commande(){
        return $this->hasmany(Commande::class);
}
      public function commandeproduit(){
        return $this->belongsToMany(CommandeProduit::class);
}

public function stock()
{
    return $this->hasOne(Stock::class);
}
}
