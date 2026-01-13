<?php

namespace App\Http\Controllers\TourGuide;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TourGuide;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardTourGuide extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tourGuideIds = TourGuide::where('user_id', $user->id)->pluck('id');

        $getRevenue = function($modifier = null) use ($tourGuideIds) {
            $base = OrderItem::where('service_type', 'tour_guide')
                ->whereIn('service_id', $tourGuideIds)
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

        $daily = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $amount = OrderItem::where('service_type', 'tour_guide')
                ->whereIn('service_id', $tourGuideIds)
                ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
                ->whereDate('created_at', $date)
                ->sum('subtotal');
            $daily[] = ['date' => $date->format('d M'), 'amount' => (float) $amount];
        }

        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $amount = OrderItem::where('service_type', 'tour_guide')
                ->whereIn('service_id', $tourGuideIds)
                ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('subtotal');
            $monthly[] = ['month' => $date->format('M Y'), 'amount' => (float) $amount];
        }

        $stats = [
            'total_guides' => TourGuide::where('user_id', $user->id)->count(),
            'active_guides' => TourGuide::where('user_id', $user->id)->where('is_active', true)->count(),
            'bookings' => OrderItem::where('service_type', 'tour_guide')->whereIn('service_id', $tourGuideIds)->count(),
        ];

        $orderIds = DB::table('order_items')
            ->where('order_items.service_type', 'tour_guide')
            ->join('tour_guides', 'order_items.service_id', '=', 'tour_guides.id')
            ->where('tour_guides.user_id', $user->id)
            ->pluck('order_items.order_id')
            ->unique();

        $recentOrders = Order::with(['user', 'items.service'])->whereIn('id', $orderIds)->latest()->limit(5)->get();

        $top = OrderItem::select('service_id as guide_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->where('service_type', 'tour_guide')
            ->whereIn('service_id', $tourGuideIds)
            ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
            ->groupBy('service_id')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->with('service')
            ->get();

        return view('tourGuide.dashboard', compact('stats', 'revenue', 'daily', 'monthly', 'recentOrders', 'top'));
    }
}
