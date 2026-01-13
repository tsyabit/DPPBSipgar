<?php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use Illuminate\Support\Facades\Auth;

class TourGuideController extends Controller
{
    public function dashboard()
    {
        $guides = TourGuide::where('user_id', Auth::id())->get();
        return view('tour_guide.dashboard', compact('guides'));
    }

    public function orders()
    {
        return view('tour_guide.orders');
    }

    public function profile()
    {
        return view('profile.index');
    }
}
