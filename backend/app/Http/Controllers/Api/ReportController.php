<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\OrderAction;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function staffPerformance(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');
        $range = [$from ?: now()->subMonth()->toDateString(), $to ?: now()->toDateString()];

        $assigned = OrderAssignment::select('user_id', DB::raw('count(*) as total_assigned'))
            ->whereBetween('assigned_at', $range)
            ->groupBy('user_id');

        $delivered = OrderAction::select('user_id', DB::raw("sum(action='deliver') as delivered"))
            ->whereBetween('performed_at', $range)
            ->groupBy('user_id');

        $cancelled = OrderAction::select('user_id', DB::raw("sum(action='cancel') as cancelled"))
            ->whereBetween('performed_at', $range)
            ->groupBy('user_id');

        $returned = OrderAction::select('user_id', DB::raw("sum(action='return') as returned"))
            ->whereBetween('performed_at', $range)
            ->groupBy('user_id');

        $data = DB::table('users')
            ->leftJoinSub($assigned, 'assigned', 'assigned.user_id', '=', 'users.id')
            ->leftJoinSub($delivered, 'delivered', 'delivered.user_id', '=', 'users.id')
            ->leftJoinSub($cancelled, 'cancelled', 'cancelled.user_id', '=', 'users.id')
            ->leftJoinSub($returned, 'returned', 'returned.user_id', '=', 'users.id')
            ->select('users.id','users.name','users.email',
                DB::raw('coalesce(assigned.total_assigned,0) as total_assigned'),
                DB::raw('coalesce(delivered.delivered,0) as delivered'),
                DB::raw('coalesce(cancelled.cancelled,0) as cancelled'),
                DB::raw('coalesce(returned.returned,0) as returned')
            )
            ->get();

        return $data;
    }
}
