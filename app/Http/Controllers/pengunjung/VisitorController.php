<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\Penginapan;
use App\Models\TourGuide;
use Illuminate\Http\Request;
use App\Models\Review;

class VisitorController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function wisataIndex()
    {
        $wisatas = Wisata::where('is_active', true)->paginate(9);
        return view('wisata.index', compact('wisatas'));
    }

    public function wisataShow(Wisata $wisata)
    {
        return view('wisata.show', compact('wisata'));
    }

    public function penginapanIndex()
    {
        $penginapans = Penginapan::where('is_active', true)->paginate(9);
        return view('penginapan.index', compact('penginapans'));
    }

    public function penginapanShow(Penginapan $penginapan)
    {
        $kamars = $penginapan->kamars;
        return view('penginapan.show', compact('penginapan', 'kamars'));
    }

    public function tourGuideIndex(Request $request)
    {
        $query = TourGuide::where('is_active', true);

        // Filter berdasarkan lokasi wisata
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $tourGuides = $query
            ->with('user')
            ->latest()
            ->paginate(9);

        /**
         * Ambil rating sekaligus (hindari N+1)
         */
        $ratings = Review::where('service_type', 'tour_guide')
            ->selectRaw('service_id, AVG(rating) as avg_rating, COUNT(*) as total_review')
            ->groupBy('service_id')
            ->get()
            ->keyBy('service_id');

        return view('tour_guides.index', compact('tourGuides', 'ratings'));
    }

    /**
     * Detail tour guide
     */
    public function show(TourGuide $tourGuide)
    {
        abort_if(!$tourGuide->is_active, 404);

        $rating = Review::ratingSummary('tour_guide', $tourGuide->id);

        return view('tour_guides.show', compact('tourGuide', 'rating'));
    }
    
    public function profile()
    {
        return view('profile.index');
    }

    public function payment()
    {
        return view('payment.index');
    }
}
