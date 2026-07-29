<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Session;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('view_user')) {
            return view('admin.user.index', [
                'title' => 'User',
                'user' => User::all(),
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
        //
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
        $validateData = $request->validate([
            'bank_id' => 'required',
            'virtual_account' => 'required',
            'name' => 'required',
            'profile' => 'file|image',
            'alamat' => 'required',
            'notelp' => 'required',
            'email' => 'required'
        ]);
        if ($request->file('profile')) {
            if ($request->OldImage) {
                Storage::disk('public')->delete($request->OldImage);
            }
            $validateData['profile'] = $request->file('profile')->store('img-profile');
        }
        // $validateData['password'] = Hash::make($validateData['password']);
       $update = User::where('id', $id)->update($validateData);

       if ($update) {
        Session::Flash('success', 'Berhasil mengedit profil');
        return redirect('/profil');
       }
       Session::Flash('error', 'Gagal mengedit profil');
       return redirect('/profil');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user, $id)
    {
        $cek = Produk::where('user_id', $id)->get()->count();
        $cek1 = Penjualan::where('user_id', $id)->get()->count();

        if ($cek > 0 || $cek1 > 0) {
            Session::Flash('ada', 'Data tidak bisa dihapus');
            return redirect('/user');
        }elseif ($cek <= 0 || $cek1 <= 0) {
        $user = User::findOrFail($id);

        Storage::disk('public')->delete($user->image);
            
        $delete = $user->delete($id);
       $delete = User::destroy('id', $id);
       if ($delete) {
        Session::Flash('success', 'Berhasil menghapus data');
        return redirect('/user');
       }
       Session::Flash('error', 'Gagal menghapus data');
       return redirect('/user');
    }
    }
}
