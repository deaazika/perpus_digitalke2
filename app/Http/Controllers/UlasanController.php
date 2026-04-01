<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    public function store(Request $request){
        DB::table('ulasan')->insert([
    'UserID' => session('user')->UserID,
    'BukuID' => $request->BukuID,
    'Ulasan' => $request->Ulasan,
    'Rating' => $request->Rating
]);

        return back();
    }

    public function balas(Request $request, $id){
      DB::table('ulasan')->insert([
    'UserID' => session('user')->UserID,
    'BukuID' => $request->BukuID,
    'Ulasan' => $request->Ulasan,
    'Rating' => $request->Rating
]);

        return back();
    }
}