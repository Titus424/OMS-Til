<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderAssignment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function reassign(Request $request, Order $order)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        DB::transaction(function () use ($order, $validated) {
            OrderAssignment::where('order_id', $order->id)->update(['active' => false]);
            OrderAssignment::create([
                'order_id' => $order->id,
                'user_id' => $validated['user_id'],
                'assigned_at' => now(),
                'active' => true,
            ]);
        });

        return response()->json(['status' => 'ok']);
    }

    public function staff()
    {
        return User::select('id','name','email')->get();
    }
}
