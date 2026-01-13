<?php

namespace App\Http\Controllers\PenyediaWisata;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Wisata;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class DashboardWisata extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // IDs of wisata provided by this user
        $wisataIds = Wisata::where('user_id', $user->id)->pluck('id');

        // Get revenue from order items (only this pedagang's products)
        $getRevenue = function($query = null) use ($wisataIds) {
            $base = OrderItem::where('service_type', 'wisata')
                ->whereIn('service_id', $wisataIds)
                ->whereHas('order', function($q) {
                    $q->whereIn('status', ['paid', 'complete']);
                }); 
            if ($query) $base = $query($base);
            return (float)$base->sum('subtotal');
        };

        // Revenue stats
        $revenue = [
            'total' => $getRevenue(),
            'today' => $getRevenue(fn($q) => $q->whereDate('created_at', today())),
            'this_week' => $getRevenue(fn($q) => $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])),
            'this_month' => $getRevenue(fn($q) => $q->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)),
            'this_year' => $getRevenue(fn($q) => $q->whereYear('created_at', now()->year)),
        ];

        $stats = [
            'total_wisata' => Wisata::where('user_id', $user->id)->count(),
            'active_wisata' => Wisata::where('user_id', $user->id)->where('is_active', true)->count(),
            'total_orders' => Order::whereHas('items', fn ($q) =>
                $q->where('service_type', 'wisata')->whereIn('service_id', $wisataIds)
            )->whereIn('status', ['paid', 'completed'])->count(),
        ];

        $recentOrders = Order::with('user')
            ->whereHas('items', fn ($q) =>
                $q->where('service_type', 'wisata')->whereIn('service_id', $wisataIds)
            )
            ->latest()
            ->limit(5)
            ->get();

        // Wisata terlaris
        $topWisata = OrderItem::select(
                'service_id',
                DB::raw('SUM(quantity) as total_pengunjung'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->where('service_type', 'wisata')
            ->whereIn('service_id', $wisataIds)
            ->whereHas('order', fn ($q) =>
                $q->whereIn('status', ['paid', 'completed'])
            )
            ->groupBy('service_id')
            ->orderByDesc('total_pendapatan')
            ->with('wisata')
            ->limit(5)
            ->get();

        return view('penyedia_wisata.dashboard', compact(
            'stats',
            'revenue',
            'recentOrders',
            'topWisata'
        ));

        // Daily revenue for last 7 days
        // $dailyRevenue = [];
        // for ($i = 6; $i >= 0; $i--) {
        //     $date = now()->subDays($i);
        //     $amount = OrderItem::where('service_type', 'wisata')
        //         ->whereIn('service_id', $wisataIds)
        //         ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
        //         ->whereDate('created_at', $date)
        //         ->sum('subtotal');
        //     $dailyRevenue[] = [
        //         'date' => $date->format('d M'),
        //         'amount' => (float) $amount,
        //     ];
        // }

        // // Monthly revenue for last 6 months
        // $monthlyRevenue = [];
        // for ($i = 5; $i >= 0; $i--) {
        //     $date = now()->subMonths($i);
        //     $amount = OrderItem::where('service_type', 'wisata')
        //         ->whereIn('service_id', $wisataIds)
        //         ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
        //         ->whereMonth('created_at', $date->month)
        //         ->whereYear('created_at', $date->year)
        //         ->sum('subtotal');
        //     $monthlyRevenue[] = [
        //         'month' => $date->format('M Y'),
        //         'amount' => (float) $amount,
        //     ];
        // }

        // // Wisata stats
        // $stats = [
        //     'total_wisata' => Wisata::where('user_id', $user->id)->count(),
        //     'active_wisata' => Wisata::where('user_id', $user->id)->where('is_active', true)->count(),
        //     'low_quota' => Wisata::where('user_id', $user->id)->where('quota', '<=', 5)->where('quota', '>', 0)->count(),
        //     'sold_out' => Wisata::where('user_id', $user->id)->where('quota', 0)->count(),
        // ];

        // // Order stats
        // $orderIds = DB::table('order_items')
        //     ->where('order_items.service_type', 'wisata')
        //     ->join('wisatas', 'order_items.service_id', '=', 'wisatas.id')
        //     ->where('wisatas.user_id', $user->id)
        //     ->pluck('order_items.order_id')
        //     ->unique();

        // $stats['total_orders'] = Order::whereIn('id', $orderIds)->whereNotIn('status', ['cancelled', 'pending'])->count();
        // $stats['pending_orders'] = Order::whereIn('id', $orderIds)->whereIn('status', ['paid', 'processing'])->count();

        // // Recent orders
        // $recentOrders = Order::with(['user', 'items.service'])
        //     ->whereIn('id', $orderIds)
        //     ->latest()
        //     ->limit(5)
        //     ->get();

        // // Top selling products
        // $topProducts = OrderItem::select('service_id as wisata_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
        //     ->where('service_type', 'wisata')
        //     ->whereIn('service_id', $wisataIds)
        //     ->whereHas('order', fn($q) => $q->whereNotIn('status', ['cancelled', 'pending']))
        //     ->groupBy('service_id')
        //     ->orderByDesc('total_revenue')
        //     ->limit(5)
        //     ->with('service')
        //     ->get();

        // // Low stock products
        // $lowQuotaWisatas = Wisata::where('user_id', $user->id)
        //     ->where('quota', '<=', 5)
        //     ->where('quota', '>', 0)
        //     ->limit(5)
        //     ->get();

        // return view('penyediaWisata.dashboard', compact(
        //     'stats', 'revenue', 'dailyRevenue', 'monthlyRevenue', 
        //     'recentOrders', 'topProducts', 'lowQuotaWisatas'
        // ));
    }
}

