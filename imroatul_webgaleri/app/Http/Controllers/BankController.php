<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use Session;

class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('view_user')) {
            return view('admin.bank.index', [
                'title' => 'User',
                'bank' => Bank::all()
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
            'jenis_bank' => 'required',
        ]);
        $create = Bank::create($validateData);

        if ($create) {
            Session::Flash('success', 'Berhasil menambah bank');
            return redirect('/bank');
        }
        Session::Flash('error', 'Gagal menambah bank');
        return redirect('/bank');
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
        $cek = User::where('bank_id', $id)->get()->count();

        if ($cek > 0 ) {
            Session::Flash('ada', 'Data tidak bisa diedit');
            return redirect('/bank');
        }elseif ($cek <= 0 ) {
            $validateData = $request->validate([
                'jenis_bank' => 'required',
            ]);
            $edit = Bank::where('id',$id)->update($validateData);
            

            if ($edit) {
                Session::Flash('success', 'Berhasil mengedit bank');
                return redirect('/bank');
            }
            Session::Flash('error', 'Gagal mengedit bank');
            return redirect('/bank');
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cek = User::where('bank_id', $id)->get()->count();

        if ($cek > 0) {
            Session::Flash('ada', 'Data tidak bisa dihapus');
            return redirect('/bank');
        }elseif ($cek <= 0) {
            $delete = Bank::destroy('id', $id);
            if ($delete) {
                Session::Flash('success', 'Data berhasil dihapus');
                return redirect('/bank');
            }
            Session::Flash('error', 'Data Gagal dihapus');
            return redirect('/bank');
        }
    }
}
