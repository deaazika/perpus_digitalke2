<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ================= DASHBOARD =================
    public function dashboard(){
        $users = DB::table('user')->get();
        return view('administrator.dashboard', compact('users'));
    }

    // ================= TAMBAH PETUGAS =================
    public function tambahPetugas(Request $request){
        DB::table('user')->insert([
            'Username' => $request->Username,
            'Password' => md5($request->Password),
            'role' => 'petugas'
        ]);

        return back();
    }

    // ================= ULASAN =================
    public function ulasan(){
        $ulasan = DB::table('ulasan')
            ->join('user', 'ulasan.UserID', '=', 'user.UserID')
            ->join('buku', 'ulasan.BukuID', '=', 'buku.BukuID')
            ->select('ulasan.*', 'user.NamaLengkap', 'buku.Judul')
            ->get();

        return view('administrator.ulasan', compact('ulasan'));
    }

    public function balasUlasan(Request $request, $id){
        DB::table('ulasan')
            ->where('UlasanID', $id)
            ->update([
                'Balasan' => $request->balasan
            ]);

        return back();
    }

    // ================= USER LOGIN =================
    public function userLogin(){
        $users = DB::table('user')->get();
        return view('administrator.user_login', compact('users'));
    }

    // ================= LAPORAN =================
public function laporan()
{
    $dipinjam = DB::table('peminjaman')
        ->join('user', 'peminjaman.UserID', '=', 'user.UserID')
        ->join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
        ->select(
            'peminjaman.PeminjamanID',
            'peminjaman.status', // 🔥 FIX DI SINI
            'peminjaman.TanggalPeminjaman',
            'user.NamaLengkap',
            'buku.Judul'
        )
        ->get();

    return view('administrator.laporan', compact('dipinjam'));
}
    // ================= LAPORAN BULANAN =================
 public function laporanBulanan(){
    $data = DB::table('peminjaman')
        ->selectRaw('MONTH(TanggalPeminjaman) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->get();

    return view('administrator.laporan_bulanan', compact('data'));
}
}