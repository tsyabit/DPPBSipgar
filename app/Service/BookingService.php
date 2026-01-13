<?php

namespace App\Services;

use App\Models\OrderItem;
use Carbon\Carbon;

class BookingService
{
    public static function isAvailable(
        string $serviceType,
        int $serviceId,
        string $start,
        ?string $end = null
    ): bool {
        return !OrderItem::where('service_type', $serviceType)
            ->where('service_id', $serviceId)
            ->whereIn('status', ['pending', 'paid', 'processing'])
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_date', [$start, $end ?? $start])
                  ->orWhereBetween('end_date', [$start, $end ?? $start])
                  ->orWhere(function ($q2) use ($start, $end) {
                      $q2->where('start_date', '<=', $start)
                         ->where('end_date', '>=', $end ?? $start);
                  });
            })
            ->exists();
    }
}
