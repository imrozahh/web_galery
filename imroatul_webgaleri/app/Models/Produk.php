<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // use HasFactory;
    protected $table = 'produk';
    protected $fillable = [
        'kategori_id',
        'user_id',
        'nama_produk',
        'slug',
        'image',
        'harga',
        'deskripsi',
        'status'
    ];
    public function kategori(){
        return $this->belongsTo(Kategori::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
