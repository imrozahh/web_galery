<?php

namespace App\Http\Controllers;

use App\Models\Detail_jual;
use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Session;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('view_user')) {
            $produk = Produk::orderBy('id','desc')->get();
            return view('admin.produk.admin', [
                'title' => 'User',
                'produk' => $produk,
                'kategori' => Kategori::all(),
            ]);
        }
        
            $produk = Produk::where('user_id', auth()->user()->id)->orderBy('id','desc')->get();
            return view('admin.produk.index', [
                'title' => 'User',
                'produk' => $produk,
                'kategori' => Kategori::all(),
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
            'kategori_id' => 'required',
            'user_id' => 'required',
            'nama_produk' => 'required',
            'slug' => 'required',
            'image' => 'file|image',
            'harga' => 'required',
            'deskripsi' => 'required',
            'status' => 'required'
        ]);
        if ($request->file('image')) {
            $validateData['image'] = $request->file('image')->store('img-image');
        }
        $create = Produk::create($validateData);

        if ($create) {
            Session::Flash('success', 'Berhasil menambah produk');
            return redirect('/produk');
        }
        Session::Flash('error', 'Gagal menambah produk');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        $produk = Produk::where('id', $produk->id)->get();
        return view('admin.produk.show',[
            'title' => 'Produk',
            'produk' => $produk
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cek = Detail_jual::where('produk_id', $id)->get()->count();

        if ($cek > 0) {
            Session::Flash('ada', 'Data tidak bisa diedit');
            return redirect('/produk');
        }elseif ($cek <= 0 ) {
        $validateData = $request->validate([
            'kategori_id' => 'required',
            'user_id' => 'required',
            'nama_produk' => 'required',
            'slug' => 'required',
            'image' => 'file|image',
            'harga' => 'required',
            'deskripsi' => 'required',
            'status' => 'required'
        ]);
        if ($request->file('image')) {
            if ($request->OldImage) {
                Storage::disk('public')->delete($request->OldImage);
            }
            $validateData['image'] = $request->file('image')->store('img-image');
        }
        $update = Produk::where('id',$id)->update($validateData);

        if ($update) {
            Session::Flash('success', 'Berhasil mengedit produk');
            return redirect('/produk');
        }
        Session::Flash('error', 'Gagal mengedit produk');
        return redirect('/produk');
    }
    }
    public function status(Request $request, $id){
        $data = Produk::findorfail($id);
        $data->status = '1';
        $data->save();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk, $id)
    {
        $cek = Detail_jual::where('produk_id', $id)->get()->count();

        if ($cek > 0) {
            Session::Flash('ada', 'Data tidak bisa dihapus');
            return redirect('/produk');
        }elseif ($cek <= 0 ) {
            $produk = Produk::findOrFail($id);

            Storage::disk('public')->delete($produk->image);
            
            $delete = $produk->delete($id);
        if ($delete) {
            Session::Flash('success', 'Berhasil menghapus produk');
            return redirect('/produk');
        }
        Session::Flash('error', 'Gagal menghapus produk');
        return redirect('/produk');
    }
    }
}
