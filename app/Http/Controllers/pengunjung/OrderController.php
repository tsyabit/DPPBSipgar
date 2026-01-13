<?php

namespace App\Http\Controllers\pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Wisata;
use App\Models\Kamar;
use App\Models\TourGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\BookingService;
use Carbon\Carbon;


class OrderController extends Controller
{
    /**
     * Pengunjung melihat daftar order miliknya
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Membuat order baru (checkout)
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:wisata,kamar,tour_guide',
            'items.*.id'   => 'required|integer',
            'items.*.qty'  => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_price' => 0,
            ]);

            $total = 0;

            // foreach ($request->items as $item) {
            //     $data = $this->resolveItem($item);

            //     $subtotal = $data['price'] * $item['qty'];
            //     $total += $subtotal;

            //     OrderItem::create([
            //         'order_id' => $order->id,
            //         'item_type' => $item['type'],
            //         'item_id' => $data['id'],
            //         'provider_id' => $data['provider_id'],
            //         'price' => $data['price'],
            //         'qty' => $item['qty'],
            //     ]);
            // }

            if ($request->service_type === 'penginapan') {

                // 2️⃣ CEK KETERSEDIAAN
                if (!BookingService::isAvailable(
                    'penginapan',
                    $request->kamar_id,
                    $request->checkin,
                    $request->checkout
                )) {
                    throw new \Exception('Kamar tidak tersedia di tanggal tersebut');
                }

                $kamar = Kamar::findOrFail($request->kamar_id);

                // 3️⃣ HITUNG SUBTOTAL
                $days = Carbon::parse($request->checkin)
                    ->diffInDays($request->checkout) + 1;

                $subtotal = $days * $kamar->price_per_night;

                // 4️⃣ SIMPAN ITEM
                OrderItem::create([
                    'order_id' => $order->id,
                    'service_type' => 'penginapan',
                    'service_id' => $kamar->id,
                    'service_name' => $kamar->type,
                    'price' => $kamar->price_per_night,
                    'quantity' => $days,
                    'subtotal' => $subtotal,
                    'start_date' => $request->checkin,
                    'end_date' => $request->checkout,
                ]);

                $total += $subtotal;
            }

            if ($request->service_type === 'wisata') {

                $wisata = Wisata::findOrFail($request->wisata_id);

                // Wisata tidak perlu cek tanggal bentrok
                $subtotal = $wisata->price * $request->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'service_type' => 'wisata',
                    'service_id' => $wisata->id,
                    'service_name' => $wisata->name,
                    'price' => $wisata->price,
                    'quantity' => $request->quantity,
                    'subtotal' => $subtotal,
                    'start_date' => $request->date,
                ]);

                $total += $subtotal;
            }

            $order->update(['total' => $total]);

            DB::commit();

            return redirect()->route('orders.show', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            abort(500, $e->getMessage());
        }
    }

    /**
     * Detail order
     */
    public function show(Order $order)
    {
        $this->authorizeOrder($order);

        $order->load('items');
        return view('orders.show', compact('order'));
    }

    /**
     * Pembayaran (simulasi)
     */
    public function pay(Order $order)
    {
        $this->authorizeOrder($order);

        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => 'manual',
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Pembayaran berhasil');
    }

    /**
     * Membatalkan order
     */
    public function cancel(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== 'pending') {
            abort(403, 'Order tidak bisa dibatalkan');
        }

        $order->update(['status' => 'cancelled']);

        return back();
    }

    /**
     * ======================
     * HELPER METHODS
     * ======================
     */

    private function resolveItem(array $item)
    {
        return match ($item['type']) {
            'wisata' => $this->getWisata($item['id']),
            'kamar' => $this->getKamar($item['id']),
            'tour_guide' => $this->getTourGuide($item['id']),
        };
    }

    private function getWisata($id)
    {
        $wisata = Wisata::findOrFail($id);

        return [
            'id' => $wisata->id,
            'price' => $wisata->price,
            'provider_id' => $wisata->user_id,
        ];
    }

    private function getKamar($id)
    {
        $kamar = Kamar::findOrFail($id);

        return [
            'id' => $kamar->id,
            'price' => $kamar->price_per_night,
            'provider_id' => $kamar->penginapan->user_id,
        ];
    }

    private function getTourGuide($id)
    {
        $guide = TourGuide::findOrFail($id);

        return [
            'id' => $guide->id,
            'price' => $guide->price,
            'provider_id' => $guide->user_id,
        ];
    }

    private function authorizeOrder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
