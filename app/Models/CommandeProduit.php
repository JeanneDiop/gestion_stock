<?php

namespace App\Models;
use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Model;

class CommandeProduit extends Model
{
    protected $table = 'commandeproduits';
    protected $guarded = [];
      public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
}
