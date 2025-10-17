<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderAction;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($request->boolean('assigned')) {
            $userId = $request->user()->id;
            $query->whereHas('assignments', fn($q) => $q->where('user_id', $userId)->where('active', true));
        }
        return $query->latest()->paginate(20);
    }

    public function show(Order $order)
    {
        $order->load(['assignments', 'actions']);
        return $order;
    }

    public function action(Request $request, Order $order)
    {
        $validated = $request->validate([
            'action' => 'required|in:confirm,pack,out-for-delivery,deliver,cancel,return',
            'notes' => 'nullable|string',
        ]);

        $action = $validated['action'];
        $before = $order->status;
        $after = match($action) {
            'confirm' => 'confirmed',
            'pack' => 'packed',
            'out-for-delivery' => 'out-for-delivery',
            'deliver' => 'delivered',
            'cancel' => 'cancelled',
            'return' => 'returned',
        };

        DB::transaction(function () use ($order, $request, $action, $before, $after) {
            $order->update(['status' => $after]);
            OrderAction::create([
                'order_id' => $order->id,
                'user_id' => $request->user()->id,
                'action' => $action,
                'from_status' => $before,
                'to_status' => $after,
                'notes' => $request->input('notes'),
                'performed_at' => now(),
            ]);
        });

        return response()->json(['status' => 'ok']);
    }
}
