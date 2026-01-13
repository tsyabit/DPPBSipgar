<?php

namespace App\Http\Controllers\PenyediaPenginapan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Penginapan;
use App\Models\Kamar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardPenginapan extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $penginapanIds = Penginapan::where('user_id', $user->id)->pluck('id');
        $kamarIds = Kamar::whereIn('penginapan_id', $penginapanIds)->pluck('id');

        $serviceFilter = function($query) use ($penginapanIds, $kamarIds) {
            return $query->where(function($q) use ($penginapanIds, $kamarIds) {
                $q->where('service_type', 'penginapan')->whereIn('service_id', $penginapanIds)
                  ->orWhere(function($q2) use ($kamarIds) {
                      $q2->where('service_type', 'kamar')->whereIn('service_id', $kamarIds);
                  });
            });
        };

        $getRevenue = function($modifier = null) use ($serviceFilter) {
            $base = OrderItem::where(function($q) use ($serviceFilter) { $serviceFilter($q); })
                ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']));
            if ($modifier) $base = $modifier($base);
            return (float) $base->sum('subtotal');
        };

        $revenue = [
            'total' => $getRevenue(),
            'today' => $getRevenue(fn($q) => $q->whereDate('created_at', today())),
            'this_week' => $getRevenue(fn($q) => $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])),
            'this_month' => $getRevenue(fn($q) => $q->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)),
        ];

        // Daily revenue (7 days)
        $daily = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $amount = OrderItem::where(function($q) use ($serviceFilter) { $serviceFilter($q); })
                ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
                ->whereDate('created_at', $date)
                ->sum('subtotal');
            $daily[] = ['date' => $date->format('d M'), 'amount' => (float) $amount];
        }

        // Monthly revenue (6 months)
        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $amount = OrderItem::where(function($q) use ($serviceFilter) { $serviceFilter($q); })
                ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('subtotal');
            $monthly[] = ['month' => $date->format('M Y'), 'amount' => (float) $amount];
        }

        // Stats
        $stats = [
            'total_penginapan' => Penginapan::where('user_id', $user->id)->count(),
            'total_kamar' => Kamar::whereIn('penginapan_id', $penginapanIds)->count(),
            'available_kamar' => Kamar::whereIn('penginapan_id', $penginapanIds)->where('is_active', true)->count(),
            'booked_rooms' => OrderItem::where('service_type', 'kamar')->whereIn('service_id', $kamarIds)->count(),
        ];

        // Recent orders
        $orderIds = DB::table('order_items')
            ->where('order_items.service_type', 'penginapan')
            ->orWhere('order_items.service_type', 'kamar')
            ->join('penginapans', function($join) use ($user) {
                $join->on('order_items.service_id', '=', 'penginapans.id')
                     ->where('order_items.service_type', 'penginapan')
                     ->where('penginapans.user_id', $user->id);
            })
            ->pluck('order_items.order_id')
            ->unique();

        $recentOrders = Order::with(['user', 'items.service'])->whereIn('id', $orderIds)->latest()->limit(5)->get();

        // Top services
        $top = OrderItem::select('service_type', 'service_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->where(function($q) use ($serviceFilter) { $serviceFilter($q); })
            ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
            ->groupBy('service_type', 'service_id')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->with('service')
            ->get();

        return view('penyediaPenginapan.dashboard', compact('stats', 'revenue', 'daily', 'monthly', 'recentOrders', 'top'));
    }
}
