<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Session;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login', [
            'title' => 'Login Agastur'
        ]);
    }

    public function verif(){
        return view('auth.reset', [
            'title' => 'Email Agastur'
        ]);
    }
    
    public function cek(Request $request){
        $data = [
            'email' => $request->input('email'),
            'password' => $request->input('password')
        ];
        if (Auth::attempt($data)) {
            return redirect('/');
        }else {
            Session::Flash('error', 'Username dan password yang Anda masukkan salah');
            return redirect('/login');
        }
    }
    public function logout(){
        Auth::logout();
        return redirect('/');
    }
    public function reset(Request $request){
        $data = User::where('email', $request->email)->get()->count();

        if ($data > 0) {
            return view('auth.sandi', [
                'title' => 'Sandi',
                'user' => $data = User::where('email', $request->email)->get()
            ]);
        }
    }
    public function sandi(Request $request, $id){
        $validateData = $request->validate([
            'password' => 'required'
        ]);
        $validateData['password'] = Hash::make($validateData['password']);
        User::where('id', $id)->update($validateData);
        Session::Flash('success', 'Berhasil reset password');
        return redirect('/login');
    }
}
