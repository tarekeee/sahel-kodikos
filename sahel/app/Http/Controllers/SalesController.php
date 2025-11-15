<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use App\Models\Operation;
use App\Models\Product;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function summary()
    {
    $totalClients = Entity::count();

        // Total operations (sales)
        $totalOperations = Operation::count();

        // Total money received (sum of total_price)
        $totalRevenue = Operation::sum('total_price');

        // Top 5 sold products (all time)
        $topProducts = Operation::select(
                'product_id',
                DB::raw('COUNT(*) as total_sold')
            )
            ->with('product:id,name')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Top 5 sold products this month
        $topProductsThisMonth = Operation::whereMonth('sale_date', Carbon::now()->month)
            ->whereYear('sale_date', Carbon::now()->year)
            ->select(
                'product_id',
                DB::raw('COUNT(*) as total_sold')
            )
            ->with('product:id,name')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return response()->json([
            'total_clients' => $totalClients,
            'total_operations' => $totalOperations,
            'total_revenue' => (float) $totalRevenue,
            'top_products_all_time' => $topProducts,
            'top_products_this_month' => $topProductsThisMonth,
        ]);
}
}