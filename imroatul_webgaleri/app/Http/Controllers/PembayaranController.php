<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Pembayaran;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;
use Session;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        return view('admin.pembayaran.index',[
            'title' => 'Pembayaran',
            'jual' => Penjualan::where('id', $id)->get(),
            'bank' => Bank::all(),
            'user' => User::where('level', 'admin')->get()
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
        $validateData = $request->validate([
            'penjualan_id' => 'required',
            'bukti' => 'file|image'
        ]);
        if ($request->file('bukti')) {
            $validateData['bukti'] = $request->file('bukti')->store('img-bukti');
        }
        Pembayaran::create($validateData);

        Session::Flash('success', 'Berhasil melakukan pembayaran');
        return redirect('/transaksi');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $produk = Pembayaran::where('penjualan_id', $id)->get();
        return view('admin.pembayaran.view',[
            'title' => 'Bayar',
            'bayar' => $produk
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
