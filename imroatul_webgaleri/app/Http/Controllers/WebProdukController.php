<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::guest()) {
            $produk = Produk::where('status',1)->orderBy('id', 'desc');
        }else{
            $produk = Produk::where('status',1)->where('user_id', '!=', auth()->user()->id)->orderBy('id', 'desc');
        }
        if (request('search')) {
            $produk = Produk::where('nama_produk', 'like', '%'.request('search').'%');
        }

        return view('produks', [
            'title' => 'Produk',
            'produk' => $produk->get(),
            'kategori' => Kategori::all()
        ]);
    }

    public function kategori($id)
    {
        if (Auth::guest()) {
            $produk = Produk::where('kategori_id', $id)->where('status', '1')->orderBy('id', 'desc');
        }else{
            $produk = Produk::where('kategori_id', $id)->where('status', '1')->where('user_id', '!=', auth()->user()->id)->orderBy('id', 'desc');
        }
        if (request('search')) {
            $produk = Produk::where('kategori_id', $id)->where('nama_produk', 'like', '%'.request('search').'%');
        }

        return view('produks', [
            'title' => 'Kategori',
            'produk' => $produk->get(),
            'kategori' => Kategori::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        $produk = Produk::where('id', $produk->id)->get();
        return view('produk',[
            'title' => 'Detail',
            'produk' => $produk,
            'kategori' => Kategori::all()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
