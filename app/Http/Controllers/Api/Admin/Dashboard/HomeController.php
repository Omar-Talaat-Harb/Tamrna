<?php

namespace App\Http\Controllers\Api\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(private DashboardService $dashboard
    ){}
    public function index(Request $request)
    {
        return response()->json(
            $this->dashboard->get()
        );

    }

    
    public function export()
    {

        $data = $this->dashboard->get();

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // so Excel shows Arabic correctly

            fputcsv($file, ['Metric', 'Value']);

            foreach ($data as $key => $value) {
                if (! is_array($value)) {
                    fputcsv($file, [$key, $value]);
                }
            }

            foreach ($data['orders_by_status'] as $status => $count) {
                fputcsv($file, ["orders_$status", $count]);
            }

            fputcsv($file, []);
            fputcsv($file, ['ID', 'Title', 'Stock']);

            foreach ($data['low_stock_products'] as $product) {
                fputcsv($file, [$product['id'], $product['title'], $product['stock']]);
            }
        }, 'dashboard.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}