<?php

namespace App\Models;
use App\Models\Produit;
use App\Models\CommandeProduit;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
   protected $guarded = [];

   public function produit()
{
    return $this->belongsTo(Produit::class);
}
         public function commandeproduit(){
        return $this->belongsToMany(CommandeProduit::class);
}
}
