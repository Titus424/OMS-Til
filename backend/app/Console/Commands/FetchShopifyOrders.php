<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Order;

class FetchShopifyOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shopify:fetch-orders {--since=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch latest Shopify orders and upsert into OMS database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $shopUrl = config('services.shopify.shop_url');
        $token = config('services.shopify.access_token');
        if (!$shopUrl || !$token) {
            $this->error('Shopify credentials not configured.');
            return;
        }

        $params = [];
        if ($since = $this->option('since')) {
            $params['created_at_min'] = $since;
        }

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $token,
        ])->get("$shopUrl/admin/api/2024-10/orders.json", array_merge([
            'status' => 'any',
            'limit' => 250,
        ], $params));

        if ($response->failed()) {
            Log::error('Shopify fetch failed', ['status' => $response->status(), 'body' => $response->body()]);
            $this->error('Failed to fetch orders');
            return;
        }

        $orders = $response->json('orders') ?? [];
        $count = 0;
        foreach ($orders as $o) {
            $record = [
                'source' => 'shopify',
                'shopify_order_id' => (string)($o['id'] ?? ''),
                'customer_name' => ($o['customer']['first_name'] ?? '') . ' ' . ($o['customer']['last_name'] ?? ''),
                'customer_email' => $o['email'] ?? null,
                'customer_phone' => $o['phone'] ?? null,
                'items' => collect($o['line_items'] ?? [])->map(fn($i) => [
                    'title' => $i['title'] ?? '',
                    'quantity' => $i['quantity'] ?? 0,
                    'price' => $i['price'] ?? 0,
                ])->all(),
                'total_price' => $o['total_price'] ?? 0,
                'currency' => $o['currency'] ?? 'USD',
                'payment_method' => $o['gateway'] ?? null,
                'shipping_address' => $o['shipping_address'] ?? null,
                'status' => 'new',
                'shopify_tags' => $o['tags'] ?? null,
                'ordered_at' => $o['created_at'] ?? null,
            ];

            if (!$record['shopify_order_id']) {
                continue;
            }

            Order::updateOrCreate(
                ['shopify_order_id' => $record['shopify_order_id']],
                $record
            );
            $count++;
        }

        $this->info("Imported/Updated $count orders");
    }
}
