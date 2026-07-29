<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    // use HasFactory;
    protected $table = 'penjualan';
    protected $fillable = [
        'user_id',
        'tgl_jual',
        'total',
        'status',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
}
