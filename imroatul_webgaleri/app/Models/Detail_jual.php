<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail_jual extends Model
{
    // use HasFactory;
    protected $table = 'detail_penjualan';
    protected $fillable = [
        'penjualan_id',
        'produk_id',
        'subtotal'
    ];
}
