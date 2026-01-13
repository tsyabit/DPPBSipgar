<?php

namespace App\Http\Controllers\pengunjung;

use App\Models\Order;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wisata;

class ReviewController extends Controller
{
    /**
     * Form review untuk 1 order item
     */
    public function create($orderItemId)
    {
        $orderItem = OrderItem::with('order')
            ->whereHas('order', function ($q) {
                $q->where('user_id', Auth::id())
                  ->where('status', 'completed');
            })
            ->findOrFail($orderItemId);

        // Cegah double review
        $alreadyReviewed = Review::where('order_id', $orderItem->order_id)
            ->where('service_type', $orderItem->service_type)
            ->where('service_id', $orderItem->service_id)
            ->exists();

        if ($alreadyReviewed) {
            abort(403, 'Item ini sudah direview');
        }

        return view('reviews.create', compact('orderItem'));
    }

    public function show(Wisata $wisata)
    {
        $rating = Review::ratingSummary('wisata', $wisata->id);

        return view('wisata.show', compact('wisata', 'rating'));
    }

    /**
     * Simpan review
     */
    public function store(Request $request, $orderItemId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $orderItem = OrderItem::with('order')
            ->whereHas('order', function ($q) {
                $q->where('user_id', Auth::id())
                  ->where('status', 'completed');
            })
            ->findOrFail($orderItemId);

        Review::create([
            'user_id'      => Auth::id(),
            'order_id'     => $orderItem->order_id,
            'service_type' => $orderItem->service_type,
            'service_id'   => $orderItem->service_id,
            'rating'       => $request->rating,
            'comment'      => $request->comment,
        ]);

        return redirect()
            ->route('orders.show', $orderItem->order_id)
            ->with('success', 'Review berhasil dikirim');
    }
}
