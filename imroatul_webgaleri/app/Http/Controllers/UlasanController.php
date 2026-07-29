<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Session;

class UlasanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        return view('admin.transaksi.ulasan',[
            'title' => 'Ulasan',
            'ulasan' => Produk::where('id', $id)->get()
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
        $suka = $request->suka;
        if ($suka == 'suka') {
            $suka1 = 1;
            $tidaksuka = 0;
        }else{
            $suka1 = 0;
            $tidaksuka = 1;
        }
        $data = Ulasan::create([
            'user_id' => $request->user_id,
            'produk_id' => $request->produk_id,
            'ulasan' => $request->ulasan,
            'suka' => $suka1,
            'tidaksuka' => $tidaksuka,
        ]);
        Session::Flash('success', 'Terima kasih atas penilaian anda');
        return redirect('/transaksi');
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
    public function destroy(string $id)
    {
        //
    }
}
