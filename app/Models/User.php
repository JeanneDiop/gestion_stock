<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;
use App\Models\Vente;


class User extends Authenticatable implements JWTSubject
{
     use HasFactory, Notifiable;

     protected $guarded = [];

   
    
       protected $hidden = [
    'password',
    'remember_token',
];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

      public function role(){
        return $this->belongsTo(Role::class);
    }

    public function vente(){
        return $this->hasmany(Vente::class);
}
}