<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ExportController extends Controller
{
    public function ordersCsv(Request $request): StreamedResponse
    {
        $orders = Order::orderByDesc('id')->limit(1000)->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="orders.csv"',
        ];
        $callback = function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id','shopify_order_id','customer_name','status','total_price']);
            foreach ($orders as $o) {
                fputcsv($out, [$o->id, $o->shopify_order_id, $o->customer_name, $o->status, $o->total_price]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function ordersPdf(Request $request)
    {
        $orders = Order::orderByDesc('id')->limit(100)->get();
        $html = view('pdf.orders', compact('orders'))->render();
        return PDF::loadHTML($html)->download('orders.pdf');
    }
}
