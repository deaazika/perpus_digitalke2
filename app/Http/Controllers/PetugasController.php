<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    public function dashboard(){
        $totalBuku = DB::table('buku')->count();
        $totalPinjam = DB::table('peminjaman')->count();
        $totalUser = DB::table('user')->where('role','user')->count();

        return view('petugas.dashboard', compact('totalBuku','totalPinjam','totalUser'));
    }
}