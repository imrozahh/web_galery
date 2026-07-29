<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use Illuminate\Http\Request;
use Session;

class KeranjangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('view_penjualan')) {
            return view('admin.keranjang.index', [
                'title' => 'Keranjang',
            ]);
            
        }
        return abort(403);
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
        $keranjang = Keranjang::where('produk_id', $request->produk_id)->where('user_id', auth()->user()->id)
        ->get()->count();
        if ($keranjang > 0) {
            Session::Flash('ada', 'Produk sudah ada di keranjang');
            return back();
        }elseif ($keranjang <= 0) {
            $validateData = $request->validate([
                'user_id' => 'required',
                'produk_id' => 'required',
                'subtotal' => 'required',
            ]);
            Keranjang::create($validateData);
            Session::Flash('success', 'Berhasil tambah keranjang');
            return back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function destroy($id)
    {
        Keranjang::destroy('id', $id);
        Session::Flash('success', 'Berhasil delete keranjang');
        return back();
    }
}
