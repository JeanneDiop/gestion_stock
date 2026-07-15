<?php

namespace App\Models;
use App\Models\Produit;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    
    protected $guarded = [];
     public function produit(){
        return $this->hasmany(Produit::class);
}
}
