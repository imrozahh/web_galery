<?php

namespace App\Http\Controllers;

use Session;
use App\Models\Bank;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    public function index(){
        return view('auth.register',[
            'title' => 'Register',
            'bank' => Bank::all()
        ]);
    }
    public function store(Request $request){
        $validateData = $request->validate([
            'bank_id' => 'required',
            'virtual_account' => 'required',
            'name' => 'required',
            'profile' => 'file|image',
            'alamat' => 'required',
            'notelp' => 'required|min:10|max:13',
            'email' => 'required|unique:users',
            'password' => 'required|min:8',
            'level' => 'required'
        ]);
        if ($request->file('profile')) {
            $validateData['profile'] = $request->file('profile')->store('img-profile');
        }
        $validateData['password'] = Hash::make($validateData['password']);
        User::create($validateData);

        Session::Flash('success', 'Berhasil melakukan registrasi');
        return redirect('/login');

    //     $user = User::create($validateData);

    // event(new Registered($user));

    // Auth::login($user);

    // return redirect(/email/verify);
    }
}
