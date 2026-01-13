<?php

namespace App\Services;

use App\Models\Order;

class OrderStatusService
{
    public static function sync(Order $order): void
    {
        $items = $order->items;

        if ($items->contains('status', 'cancelled')) {
            $order->update(['status' => 'cancelled']);
            return;
        }

        if ($items->every(fn ($i) => $i->status === 'completed')) {
            $order->update(['status' => 'completed']);
            return;
        }

        if ($items->contains('status', 'processing')) {
            $order->update(['status' => 'processing']);
            return;
        }

        if ($items->every(fn ($i) => $i->status === 'pending')) {
            $order->update(['status' => 'pending']);
            return;
        }

        if ($order->status === 'paid') {
            return;
        }
    }
}
