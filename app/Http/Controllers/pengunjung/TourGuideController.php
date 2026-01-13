<?php

namespace App\Http\Controllers\pengunjung;

use App\Http\Controllers\Controller;
use App\Models\TourGuide;
use App\Models\Review;
use Illuminate\Http\Request;

class TourGuideController extends Controller
{
    /**
     * Display a listing of the tour guides.
     */
    public function index(Request $request)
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
     * Display the specified tour guide.
     */
    public function show($tourGuide)
    {
        abort_if(!$tourGuide->is_active, 404);

        $rating = Review::ratingSummary('tour_guide', $tourGuide->id);

        return view('tour_guides.show', compact('tourGuide', 'rating'));
    }
}