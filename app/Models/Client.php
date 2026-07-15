<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Vente;
class Client extends Model
{
     protected $guarded = [];
        public function vente(){
        return $this->hasmany(Vente::class);
}
       public function commande(){
        return $this->hasmany(Commande::class);
}
}
