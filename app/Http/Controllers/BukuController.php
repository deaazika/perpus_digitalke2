<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function index(){
        $buku = DB::table('buku')->get();
        return view('buku.index', compact('buku'));
    }

    public function create(){
        return view('buku.tambah');
    }

    public function store(Request $request){
        $file = $request->file('Foto');
        $namaFile = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('foto'), $namaFile);

        DB::table('buku')->insert([
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'Foto' => $namaFile,
            'Stok' => $request->Stok
        ]);

        return redirect('/buku');
    }

    public function edit($id){
        $buku = DB::table('buku')->where('BukuID',$id)->first();
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id){
        if($request->hasFile('Foto')){
            $file = $request->file('Foto');
            $namaFile = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('foto'), $namaFile);

            DB::table('buku')->where('BukuID',$id)->update([
                'Foto' => $namaFile
            ]);
        }

        DB::table('buku')->where('BukuID',$id)->update([
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'Stok' => $request->Stok
        ]);

        return redirect('/buku');
    }

    public function destroy($id){
        DB::table('buku')->where('BukuID',$id)->delete();
        return back();
    }

    public function detail($id){
        $buku = DB::table('buku')->where('BukuID',$id)->first();

        $ulasan = DB::table('ulasan')
    ->join('user','user.UserID','=','ulasan.UserID')
    ->where('BukuID',$id)
    ->get();

        return view('buku.detail', compact('buku','ulasan'));
    }
}