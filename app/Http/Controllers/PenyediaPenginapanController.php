<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use Illuminate\Support\Facades\Auth;

class PenyediaPenginapanController extends Controller
{
    public function dashboard()
    {
        $penginapans = Penginapan::where('user_id', Auth::id())->get();
        return view('penyedia_penginapan.dashboard', compact('penginapans'));
    }

    public function rooms(Penginapan $penginapan)
    {
        $kamars = $penginapan->kamars;
        return view('penyedia_penginapan.rooms', compact('kamars'));
    }

    public function orders()
    {
        return view('penyedia_penginapan.orders');
    }

    public function profile()
    {
        return view('profile.index');
    }
}
