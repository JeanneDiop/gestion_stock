<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Payementvente;
use App\Models\Client;
use App\Models\User;
class Vente extends Model
{
     protected $guarded = [];
        public function payementvente(){
        return $this->hasmany(Payementvente::class);
}
 public function client(){
        return $this->belongsTo(Client::class);
    }

     public function user(){
        return $this->belongsTo(User::class);
    }
}
