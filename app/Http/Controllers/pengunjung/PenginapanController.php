<?php

namespace App\Http\Controllers\pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Penginapan;
use Illuminate\Http\Request;
use App\Models\Review;

class PenginapanController extends Controller
{
    /**
     * Display the shop homepage with products.
     */
    public function index(Request $request)
    {
        $query = Penginapan::active();
        
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        $penginapans = $query->with('penyedia_penginapan')->latest()->paginate(20);
        $categories = Penginapan::active()->distinct()->pluck('category');
        
        return view('penginapan.index', compact('penginapans', 'categories'));
    }

    /**
     * Display a single product.
     */
    public function show(Penginapan $penginapan)
    {
        // Load reviews with user data
        $penginapan->load(['reviews.user', 'penyedia_penginapan']);
        
        // Calculate sold count from completed orders
        $soldCount = \App\Models\OrderItem::where('product_id', $penginapan->id)
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->sum('quantity');
        
            
        $rating = Review::ratingSummary('penginapan', $penginapan->id);
        // Calculate average rating
        $avgRating = $penginapan->reviews->avg('rating') ?? 0;
        $reviewCount = $penginapan->reviews->count();
        
        $relatedpenginapan = penginapan::active()
            ->inStock()
            ->where('category', $penginapan->category)
            ->where('id', '!=', $penginapan->id)
            ->limit(4)
            ->get();
            
        return view('penginapan.show', compact('penginapan', 'relatedWisata', 'soldCount', 'avgRating', 'reviewCount'));
    }
}
