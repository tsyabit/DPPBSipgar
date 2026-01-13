<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PenyediaWisataController extends Controller
{
    public function dashboard()
    {
        $wisatas = Wisata::where('user_id', Auth::id())->get();
        return view('penyedia_wisata.dashboard', compact('wisatas'));
    }

    public function create()
    {
        return view('penyedia_wisata.create');
    }

    public function store(Request $request)
    {
        Wisata::create([
            'user_id' => Auth::id(),
            ...$request->all()
        ]);

        return redirect()->route('penyedia.wisata.dashboard');
    }

    public function orders()
    {
        return view('penyedia_wisata.orders');
    }

    public function profile()
    {
        return view('profile.index');
    }
}
