<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ShopifyService
{
    public function __construct(
        private readonly string $shopUrl = '',
        private readonly string $accessToken = '',
    ) {
        $this->shopUrl = config('services.shopify.shop_url');
        $this->accessToken = config('services.shopify.access_token');
    }

    public function get(string $endpoint, array $params = [])
    {
        return Http::withHeaders([
            'X-Shopify-Access-Token' => $this->accessToken,
        ])->get(rtrim($this->shopUrl, '/').'/admin/api/2024-10/'.ltrim($endpoint, '/'), $params);
    }

    public function put(string $endpoint, array $payload = [])
    {
        return Http::withHeaders([
            'X-Shopify-Access-Token' => $this->accessToken,
            'Content-Type' => 'application/json',
        ])->put(rtrim($this->shopUrl, '/').'/admin/api/2024-10/'.ltrim($endpoint, '/'), $payload);
    }
}
