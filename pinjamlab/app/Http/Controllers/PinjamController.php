<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPeminjaman;
use Illuminate\Http\Request;

class PinjamController extends Controller
{
    //
    public function index(){
        $user = auth()->user()x;

        $data = TransaksiPeminjaman::with('user')
        ->when($user->role == 'anggota', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->latest()
        ->get();
        return view('pinjam.index', compact('data'));
    }
}
