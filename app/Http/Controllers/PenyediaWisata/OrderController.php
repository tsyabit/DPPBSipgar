<?php

namespace App\Http\Controllers\PenyediaWisata;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get orders that contain this penyedia's wisata
        $orderIds = DB::table('order_items')
            ->where('order_items.service_type', 'wisata')
            ->join('wisatas', 'order_items.service_id', '=', 'wisatas.id')
            ->where('wisatas.user_id', $user->id)
            ->pluck('order_items.order_id')
            ->unique();

        $query = Order::with(['user', 'items.service'])
            ->whereIn('id', $orderIds);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('penyediaWisata.orders.partials.table', compact('orders'))->render(),
            ]);
        }

        return view('penyediaWisata.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $user = Auth::user();

        // Verify this order contains penyedia's wisata
        $hasWisatas = DB::table('order_items')
            ->where('order_items.service_type', 'wisata')
            ->join('wisatas', 'order_items.service_id', '=', 'wisatas.id')
            ->where('order_items.order_id', $order->id)
            ->where('wisatas.user_id', $user->id)
            ->exists();

        if (!$hasWisatas) {
            abort(403);
        }

        $order->load(['user', 'items.service']);

        return view('penyediaWisata.orders.show', compact('order'));
    }

     public function confirm(Order $order)
    {
        if ($order->status !== 'paid') {
            return back()->with('error', 'Pesanan belum dibayar');
        }

        $order->update([
            'status' => 'completed'
        ]);

        return back()->with('success', 'Pesanan berhasil dikonfirmasi');
    }

    /**
     * Batalkan pesanan
     */
    public function cancel(Order $order)
    {
        if (!in_array($order->status, ['pending', 'paid'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan');
        }

        $order->update([
            'status' => 'cancelled'
        ]);

        return back()->with('success', 'Pesanan dibatalkan');
    }
}
