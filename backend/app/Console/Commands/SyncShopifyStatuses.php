<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Order;

class SyncShopifyStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shopify:sync-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync OMS order status/tags back to Shopify';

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

        $orders = Order::whereIn('status', ['confirmed','packed','out-for-delivery','delivered','cancelled','returned'])
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        foreach ($orders as $order) {
            $tags = trim(($order->shopify_tags ? $order->shopify_tags.',' : '').$this->mapStatusToTag($order->status), ',');
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
                'Content-Type' => 'application/json',
            ])->put("$shopUrl/admin/api/2024-10/orders/{$order->shopify_order_id}.json", [
                'order' => [
                    'id' => (int)$order->shopify_order_id,
                    'tags' => $tags,
                ],
            ]);

            if ($response->failed()) {
                Log::error('Shopify update failed', ['order_id' => $order->id, 'status' => $response->status(), 'body' => $response->body()]);
            }
        }

        $this->info('Sync complete');
    }

    private function mapStatusToTag(string $status): string
    {
        return match($status) {
            'confirmed' => 'confirmed',
            'packed' => 'packed',
            'out-for-delivery' => 'out-for-delivery',
            'delivered' => 'delivered',
            'cancelled' => 'cancelled',
            'returned' => 'returned',
            default => $status,
        };
    }
}
