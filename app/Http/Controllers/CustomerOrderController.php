<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    // Display the customer's orders
    public function index(): View
    {
        $orders = Auth::user()
            ->orders()
            ->latest()
            ->get();

        return view('customer.orders', compact('orders'));
    }

    /**
     * Return status and active-queue position data for the authenticated customer's orders.
     */
    public function statusSnapshot(): JsonResponse
    {
        $userId = Auth::id();
        $orders = Auth::user()->orders()->get(['id', 'status']);

        $positionQuery = DB::table('orders as earlier_orders')
            ->selectRaw('COUNT(*)')
            ->whereIn('earlier_orders.status', Order::ACTIVE_STATUSES)
            ->whereNull('earlier_orders.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereColumn('earlier_orders.created_at', '<', 'orders.created_at')
                    ->orWhere(function (Builder $sameTimestamp): void {
                        $sameTimestamp->whereColumn('earlier_orders.created_at', '=', 'orders.created_at')
                            ->whereColumn('earlier_orders.id', '<=', 'orders.id');
                    });
            });

        $positions = Order::query()
            ->where('user_id', $userId)
            ->whereIn('status', Order::ACTIVE_STATUSES)
            ->select(['id'])
            ->selectSub($positionQuery, 'queue_position')
            ->pluck('queue_position', 'id');

        return response()->json([
            'orders' => $orders->map(static fn (Order $order): array => [
                'id' => $order->id,
                'status' => $order->status,
                'queue_position' => $positions->has($order->id)
                    ? (int) $positions->get($order->id)
                    : null,
            ])->values(),
        ]);
    }

     // Cancel a customer's order
    public function cancel(Order $order): RedirectResponse
    {
        // Only the owner can cancel their own order
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Only Pending orders can be cancelled
        if ($order->status !== 'Pending') {
            return back()->with('error', 'This order can no longer be cancelled.');
        }

         // Update the order status
        $order->update(['status' => 'Cancelled']);

          // Record the cancellation in the activity log
        \App\Models\ActivityLog::record(
            'cancelled',
            'Orders',
            "Customer cancelled Order #{$order->id} ({$order->pizza_name})."
        );

        return back()->with('success', 'Your order has been cancelled.');
    }
}
