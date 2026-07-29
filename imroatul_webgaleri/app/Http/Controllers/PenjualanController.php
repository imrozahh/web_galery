<?php

namespace App\Http\Controllers;

use App\Mail\SendEmail;
use App\Models\Detail_jual;
use App\Models\Keranjang;
use App\Models\Penjualan;
use App\Models\Vdetail;
use App\Models\Vkeranjang;
use Illuminate\Http\Request;
use Session;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.transaksi.index', [
            'title' => 'Transaksi',
            'admin' => Vdetail::orderBy('id', 'desc')->get()
        ]);
    }

    public function penjualan()
    {
        if (auth()->user()->can('view_penjualan')) {
            return view('admin.penjualan.index', [
                'title' => 'Penjualan'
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

    public function editStatus(Request $request, $id){
        $validateData = $request->validate([
            'status' => 'required',
        ]);
        Penjualan::where('id', $id)
        ->update($validateData);
        return back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = Penjualan::create([
            'user_id' => $request->idPemilikKeranjang,
            'tgl_jual' => $request->tgl_jual,
            'total' => $request->total,
            'status' => 'belum bayar',
        ]);
        $keranjang = Vkeranjang::where('id_pemilik_keranjang', auth()->user()->id)
        ->where('id_pemilik_barang',$request->pemilikBarang)->get();
        foreach ($keranjang as $row) {
            $detail = Detail_jual::create([
                'penjualan_id' => $data->id,
                'produk_id' => $row->produk_id,
                'subtotal' => $row->subtotal
            ]);
            Keranjang::destroy('id', $row->id);
        }
        Session::Flash('success', 'Berhasil checkout produk. Silahkan lakukan pembayaran.');
        return redirect('/transaksi');
    }

    public function email($id){
        $data = Vdetail::where('penjualan_id', $id)->get();
        foreach ($data as $row) {
        $data1 = Penjualan::where('id', $id)->get();
            $details = [
                'title' => 'Mail From Agastur Gallery',
                'body' => 'Silahkan klik link ini lalu download gambar http://127.0.0.1:8000/storage/'.$row->image,
                'kirim' => $row->penjualan_id,
            ];
            
            foreach ($data1 as $row1) {
                \Mail::to('aimroatul179@gmail.com')->send(new SendEmail($details));
            }
        }
        Session::Flash('success', 'Berhasil kirim gambar ke email');
        return back();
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
        Detail_jual::destroy('id', $id);
        Session::Flash('success', 'Berhasil batal');
        return redirect('/transaksi');
    }
}
