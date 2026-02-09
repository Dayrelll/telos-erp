<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;

class DailyOrderReportService
{
    public function generate()
    {
        $date = Carbon::today();

        return [
            'date' => $date->format('d/m/Y'),
            'total_orders' => Order::whereDate('created_at', $date)->count(),
        ];
    }
}
