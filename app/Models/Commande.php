<?php

namespace App\Models;
use App\Models\Client;
use App\Models\CommandeProduit;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $guarded = [];
    public function Client(){
        return $this->belongsTo(Client::class);
    }
         public function commandeproduits(){
        return $this->hasMany(CommandeProduit::class);
}
}
