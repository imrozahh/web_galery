<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Produk;


class Keranjang extends Model
{
    //use HasFactory;

    protected $table = 'keranjang';
    protected $fillable = [
        'user_id',
        'produk_id',
        'subtotal',
    ];
    public function produk(){
        return $this->belongsTo(Produk::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
