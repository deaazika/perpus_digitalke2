<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function index(){
        return view('login');
    }

    public function login(Request $request){

        // VALIDASI INPUT
        $request->validate([
            'Username' => 'required',
            'Password' => 'required'
        ]);

        $user = DB::table('user')
            ->where('Username', $request->Username)
            ->where('Password', md5($request->Password))
            ->first();

        if($user){

            // SIMPAN SESSION USER
            Session::put('user', $user);

            // DEBUG (hapus kalau sudah yakin jalan)
            // dd(Session::get('user'));

            if($user->role == 'admin'){
                return redirect('/admin');
            }elseif($user->role == 'petugas'){
                return redirect('/petugas');
            }else{
                return redirect('/user');
            }
        }

        return back()->with('error','Username atau Password salah');
    }

    public function logout(){
        Session::flush();
        return redirect('/login');
    }

    public function register(){
        return view('register');
    }

    public function storeRegister(Request $request){

        $request->validate([
            'Username' => 'required',
            'Password' => 'required',
            'Email' => 'required',
            'NamaLengkap' => 'required',
            'Alamat' => 'required'
        ]);

        DB::table('user')->insert([
            'Username' => $request->Username,
            'Password' => md5($request->Password),
            'Email' => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat' => $request->Alamat,
            'role' => 'user'
        ]);

        return redirect('/login')->with('success','Register berhasil');
    }
}