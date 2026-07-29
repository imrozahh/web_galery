<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Vdetail;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.laporan.index',[
            'title' => 'Laporan'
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
    public function cetak(Request $request)
    {
        $jual = 0;
        $beli = 0;
        $jualbeli = 0;
        $liat = 0;

        $user = User::where('level', 'user')->get();
        foreach ($user as $row) {
            $produk = Produk::where('user_id', $row->id)->get()->count();
            $transaksi = Penjualan::where('user_id', $row->id)->get()->count();
    
            if ($transaksi > 0 || $produk > 0) {
                $jualbeli += 1;
            }if ($transaksi <= 0 || $produk <= 0) {
                $liat += 1;
            }
            $jual = $jualbeli - $produk;
            $beli = $jualbeli - $transaksi;
        }
        $dari = $request->dari;
        $sampai = $request->sampai;
        $user1 = $user->count() + 1;
        $laporan = Vdetail::whereBetween('tgl_jual', [$dari,$sampai])->get();
        $total_seluruh = $laporan->sum('total');
        // $jml = $laporan->count();
        // $biaya = $jml * 20000;
        return view('admin.laporan.cetak', [
            'title' => 'Laporan Cetak',
            'jualbeli' => $jualbeli,
            'jual' => $jual,
            'beli' => $beli,
            'semua' => $user1,
            'laporan' => $laporan,
            'total_seluruh' => $total_seluruh,
            // 'biaya' => $biaya,
        ]);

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
