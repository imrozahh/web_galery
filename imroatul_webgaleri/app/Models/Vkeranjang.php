<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vkeranjang extends Model
{
    // use HasFactory;
    protected $table = 'vkeranjang';
    public function produk(){
        return $this->belongsTo(Produk::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
