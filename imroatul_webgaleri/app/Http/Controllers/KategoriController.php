<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Session;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('view_user')) {
            return view('admin.kategori.index', [
                'title' => 'User',
                'kategori' => Kategori::all()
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
        $validateData = $request->validate([
            'nama_kategori' => 'required',
        ]);
        $create = Kategori::create($validateData);

        if ($create) {
            Session::Flash('success', 'Berhasil menambah data');
            return redirect('/kategori');
        }
        Session::Flash('error', 'Gagal menambah data');
        return redirect('/kategori');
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
        $cek = Produk::where('kategori_id', $id)->get()->count();

        if ($cek > 0) {
            Session::Flash('ada', 'Data tidak bisa diedit');
            return redirect('/kategori');
        }elseif ($cek <= 0 ) {
            $validateData = $request->validate([
                'nama_kategori' => 'required',
            ]);
            $update = Kategori::where('id',$id)->update($validateData);
    
            if ($update) {
                Session::Flash('success', 'Berhasil mengedit data');
                return redirect('/kategori');
            }
            Session::Flash('error', 'Gagal mengedit data');
            return redirect('/kategori');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cek = Produk::where('kategori_id', $id)->get()->count();

        if ($cek > 0) {
            Session::Flash('ada', 'Data tidak bisa dihapus');
            return redirect('/kategori');
        }elseif ($cek <= 0 ) {
           $delete = Kategori::destroy('id', $id);
    
           if ($delete) {
            Session::Flash('success', 'Berhasil menghapus data');
            return redirect('/kategori');
           }
           Session::Flash('error', 'Gagal menghapus data');
           return redirect('/kategori');
        }
    }
}
