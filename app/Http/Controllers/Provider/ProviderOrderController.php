<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\OrderStatusService;

class ProviderOrderController extends Controller
{
    /**
     * Dashboard pesanan milik penyedia
     */
    public function index()
    {
        $providerId = Auth::id();

        $orderItems = OrderItem::with('order.user')
            ->where('provider_id', $providerId)
            ->latest()
            ->get();

        return view('provider.orders.index', compact('orderItems'));
    }

    /**
     * Detail pesanan (berdasarkan order_item)
     */
    public function show(OrderItem $orderItem)
    {
        $this->authorizeProvider($orderItem);

        $orderItem->load('order.user');

        return view('provider.orders.show', compact('orderItem'));
    }

    /**
     * Update status pesanan oleh penyedia
     */
    public function updateStatus(Request $request, OrderItem $orderItem)
    {
        $this->authorizeProvider($orderItem);

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        // $orderItem->update([
        //     'status' => $request->status,
        // ]);
        
        $orderItem->update([
            'status' => $request->status,
        ]);

        OrderStatusService::sync($orderItem->order);


        return back()->with('success', 'Status pesanan diperbarui');
    }
    

    /**
     * ======================
     * AUTHORIZATION
     * ======================
     */
    private function authorizeProvider(OrderItem $orderItem)
    {
        if ($orderItem->provider_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }
    }
}
