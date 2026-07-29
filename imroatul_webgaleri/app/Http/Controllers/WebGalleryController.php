<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class WebGalleryController extends Controller
{
    //
    public function index(){
        
        $produks = Produk::where('status', '1')->orderBy('id', 'desc')->get();
        
        return view('home',[
            'title' => 'Home Agastur',
            'produk' => $produks,
            'kategori' => Kategori::all()
        ]);
    }
}
