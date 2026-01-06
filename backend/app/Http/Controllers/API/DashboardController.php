<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStats()
    {
        return response()->json([
            'today_sales' => 1850000,
            'today_orders' => 42,
            'new_customers' => 18,
            'stock_count' => 156,
            'weekly_sales' => [
                ['day' => 'ຈັນ', 'value' => 45],
                ['day' => 'ອັງ', 'value' => 52],
                ['day' => 'ພຸດ', 'value' => 48],
                ['day' => 'ພະ', 'value' => 65],
                ['day' => 'ສຸກ', 'value' => 70],
                ['day' => 'ເສົາ', 'value' => 58],
                ['day' => 'ອາ', 'value' => 40],
            ],
            'top_products' => [
                ['id' => 1, 'name' => 'ກາເຟນົມເຢັນ', 'total_qty' => 128, 'total_revenue' => 3200000],
                ['id' => 2, 'name' => 'ອາເມລິກາໂນ້', 'total_qty' => 95, 'total_revenue' => 1900000],
            ],
            'recent_orders' => \App\Models\Order::latest()->take(5)->get()
        ]);
    }
}
