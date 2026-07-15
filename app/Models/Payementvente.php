<?php

namespace App\Models;
use App\Models\Vente;

use Illuminate\Database\Eloquent\Model;

class Payementvente extends Model
{
    protected $guarded = [];
    public function vente(){
        return $this->belongsTo(Vente::class);
    }
}
