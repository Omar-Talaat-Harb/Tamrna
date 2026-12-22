<?php 

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function get()
    {

    $key = 'dashboard.stats.' . app()->getLocale();
    $stats = Cache::remember($key, now()->addMinutes(5), function () {
            $threshold=5;
        $orders = Order::query()
            ->selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN status = ? THEN 1 END) as pending,
                COUNT(CASE WHEN status = ? THEN 1 END) as paid,
                COUNT(CASE WHEN status = ? THEN 1 END) as cancelled,
                COALESCE(SUM(CASE WHEN status = ? THEN total END), 0) as sales
            ', ['pending', 'paid', 'cancelled', 'paid'])
            ->toBase()
            ->first();
        $products = Product::query()
            ->selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN stock <= ? THEN 1 END) as low_stock
            ', [$threshold])
            ->toBase()
            ->first();

        $lowStockProducts = Product::withTranslation()
            ->where('stock', '<=', $threshold)
            ->orderBy('stock')
            ->limit(10)
            ->get(['id', 'stock'])
            ->map(fn ($p) => ['id' => $p->id, 'title' => $p->title, 'stock' => $p->stock])
            ->all();


        return [
            'orders_count' => $orders->total,
            'orders_by_status' => [
                'pending' => $orders->pending,
                'paid' => $orders->paid,
                'cancelled' => $orders->cancelled,
            ],
            'total_sales' => (float) $orders->sales,
            'clients_count' => User::where('role_id', 2)->count(), 
            'products_count' => $products->total,
            'low_stock_count' => $products->low_stock,
            'low_stock_products' => $lowStockProducts,
        ];
    });
    return $stats;


    }
}