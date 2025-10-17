<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AutoAssignOrders extends Command
{
    protected $signature = 'orders:auto-assign';

    protected $description = 'Distribute new unassigned orders equally among active staff';

    public function handle()
    {
        $staff = User::query()->whereNull('disabled_at')->pluck('id')->all();
        if (empty($staff)) {
            $this->info('No active staff.');
            return;
        }

        $unassignedOrders = Order::where('status', 'new')
            ->whereDoesntHave('assignments')
            ->orderBy('id')
            ->get();

        if ($unassignedOrders->isEmpty()) {
            $this->info('No orders to assign.');
            return;
        }

        $index = 0;
        DB::transaction(function () use ($unassignedOrders, $staff, &$index) {
            foreach ($unassignedOrders as $order) {
                $userId = $staff[$index % count($staff)];
                OrderAssignment::create([
                    'order_id' => $order->id,
                    'user_id' => $userId,
                    'assigned_at' => now(),
                    'active' => true,
                ]);
                $index++;
            }
        });

        $this->info('Assigned ' . $unassignedOrders->count() . ' orders.');
    }
}
