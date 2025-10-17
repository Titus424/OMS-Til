<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class IntegrityCheckOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:integrity-check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Detect duplicate or missing Shopify orders and log issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $duplicates = Order::select('shopify_order_id')
            ->groupBy('shopify_order_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('shopify_order_id');

        foreach ($duplicates as $id) {
            Log::warning('Duplicate Shopify order id detected', ['shopify_order_id' => $id]);
        }

        $this->info('Integrity check complete. Duplicates: '.count($duplicates));
    }
}
