<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PeminjamanController extends Controller
{
    // =========================
    // HALAMAN KONFIRMASI PINJAM
    // =========================
    public function create($id)
    {
        // CEGAH ADMIN / PETUGAS
        if(session('role') != 'user'){
            return redirect('/login');
        }

        $buku = DB::table('buku')->where('BukuID', $id)->first();

        if(!$buku){
            return redirect('/user')->with('error', 'Buku tidak ditemukan');
        }

        return view('pinjam.form', compact('buku'));
    }

    // =========================
    // PROSES SIMPAN PEMINJAMAN
    // =========================
   public function store(Request $request)
{
    if (!Session::has('user')) {
        return redirect('/login');
    }

    DB::table('peminjaman')->insert([
    'UserID' => Session::get('user')->UserID,
    'BukuID' => $request->BukuID,
    'TanggalPeminjaman' => date('Y-m-d')
]);

    return redirect('/user')->with('success','Berhasil meminjam buku');
}

    // =========================
    // HALAMAN DATA PEMINJAMAN
    // =========================
    public function index()
    {
        // ADMIN / PETUGAS → lihat semua
        if(session('role') == 'admin' || session('role') == 'petugas'){
            $data = DB::table('peminjaman')
                ->join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
                ->join('user', 'peminjaman.UserID', '=', 'user.UserID')
                ->select('peminjaman.*', 'buku.Judul', 'user.NamaLengkap')
                ->get();

            return view('peminjaman.index', compact('data'));
        }

        // USER → lihat milik sendiri
        $data = DB::table('peminjaman')
            ->join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
            ->where('peminjaman.UserID', session('user_id'))
            ->select('peminjaman.*', 'buku.Judul')
            ->get();

        return view('peminjaman.index', compact('data'));
    }

    // =========================
    // KEMBALIKAN BUKU
    // =========================
    public function kembali($id)
{
    DB::table('peminjaman')
        ->where('PeminjamanID', $id)
        ->update([
            'Status' => 'dikembalikan',
            'TanggalPengembalian' => date('Y-m-d')
        ]);

    return back()->with('success','Buku berhasil dikembalikan');
}
}