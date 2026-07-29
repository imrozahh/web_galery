<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Kirim;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;
use Session;

class KirimController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        return view('admin.penjualan.kirim',[
            'title' => 'Pembayaran',
            'jual' => Penjualan::where('id', $id)->get(),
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
            'bukti_kirim' => 'file|image'
        ]);
        if ($request->file('bukti_kirim')) {
            $validateData['bukti_kirim'] = $request->file('bukti_kirim')->store('img-bukti_kirim');
        }
        Kirim::create($validateData);

        Session::Flash('success', 'Berhasil mengirim');
        return redirect('/penjualan');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $produk = Kirim::where('penjualan_id', $id)->get();
        return view('admin.pembayaran.kirim',[
            'title' => 'Bayar',
            'kirim' => $produk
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
