<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function dashboard()
    {
        $buku = DB::table('buku')->get();

        return view('user.dashboard', compact('buku'));
    }
}