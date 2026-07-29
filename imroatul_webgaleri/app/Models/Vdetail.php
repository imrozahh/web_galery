<?php

namespace App\Models;

use App\Models\User;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vdetail extends Model
{
    // use HasFactory;
    protected $table = 'vdetail';
    public function produk(){
        return $this->belongsTo(Produk::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
