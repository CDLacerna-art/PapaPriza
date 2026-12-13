<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    // BITOIN - Display orders and reports on the admin page.
    public function index(Request $request): View
    {
        // Check if the selected dates are valid.
        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $fromDate = $request->query('from');
        $toDate = $request->query('to');

        $ordersQuery = Order::query()->latest();
        $this->applyDateRange($ordersQuery, $fromDate, $toDate);
        $orders = $ordersQuery->paginate(25)->withQueryString();

        $pendingOrdersQuery = Order::query()->where('status', 'Pending');
        $this->applyDateRange($pendingOrdersQuery, $fromDate, $toDate);
        $pendingOrders = $pendingOrdersQuery->count();

        // Get the data needed for the reports.
        $reports = $this->getReportData($fromDate, $toDate);

        return view('admin.orders', compact('orders', 'reports', 'fromDate', 'toDate', 'pendingOrders'));
    }

    /**
     * Return the current actionable order count for the authorized admin navigation.
     */
    public function actionableOrderCount(): JsonResponse
    {
        return response()->json([
            'count' => Order::query()->where('status', 'Pending')->count(),
        ]);
    }

    // Update an order's status and record the activity
    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:Pending,Preparing,Cooking,Delivery,Completed',
            ],
        ]);
    // Find the order using its ID.
        $order = Order::findOrFail($id);

    // Do not allow changes if the order is cancelled.
        if ($order->status === 'Cancelled') {
            return redirect()
                ->route('admin.orders')
                ->with('success', 'This order was cancelled and can no longer be changed.');
        }

        $allowedNextStatuses = Order::ADMIN_STATUS_TRANSITIONS[$order->status] ?? [];

        if ($validated['status'] !== $order->status && ! in_array($validated['status'], $allowedNextStatuses, true)) {
            return redirect()
                ->route('admin.orders')
                ->withErrors(['status' => 'Choose the current status or the next valid status in the order workflow.']);
        }

        if ($validated['status'] === $order->status) {
            return redirect()
                ->route('admin.orders')
                ->with('success', 'The order status is unchanged.');
        }

        $oldStatus = $order->status;
        $newStatus = $validated['status'];
    // Save the new order status. 
        $order->status = $newStatus;
        $order->save();

    // Record the status change in the activity log.
        ActivityLog::record(
            'updated',
            'Orders',
            "Admin updated Order #{$order->id} status from {$oldStatus} to {$newStatus}."
        );

        return redirect()
            ->route('admin.orders')
            ->with('success', 'Order status updated successfully!');
    }

    // Delete an order after recording the activity.
    public function destroy($id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        // Record the deletion before deleting the order.
        ActivityLog::record(
            'deleted',
            'Orders',
            "Admin deleted Order #{$order->id} for {$order->customer_name} ({$order->pizza_name})."
        );

        $order->delete();

        return redirect()
            ->route('admin.orders')
            ->with('success', "Order #{$id} has been deleted successfully.");
    }

    // Get the data needed for the admin reports.
    private function getReportData(?string $fromDate, ?string $toDate): array
    {
        $baseQuery = Order::query();

        $this->applyDateRange($baseQuery, $fromDate, $toDate);

        // Count the orders.
        $totalOrders = (clone $baseQuery)->count();

        // Calculate sales without cancelled orders. 
        $totalSales = (clone $baseQuery)
            ->where('status', '!=', 'Cancelled')
            ->sum('pizza_price');

        // Count the orders for each status.
        $statusCounts = (clone $baseQuery)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Get the number of orders and sales for each day. 
        $ordersPerDayQuery = (clone $baseQuery)
            ->selectRaw('DATE(created_at) as order_date')
            ->selectRaw('count(*) as total_orders')
            ->selectRaw(
                'SUM(CASE WHEN status <> ? THEN pizza_price ELSE 0 END) as total_sales',
                ['Cancelled']
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderByDesc(DB::raw('DATE(created_at)'));

        // Show only the latest 14 days if no dates are selected.
        if (!$fromDate && !$toDate) {
            $ordersPerDayQuery->limit(14);
        }

        $ordersPerDay = $ordersPerDayQuery->get();

        // Get the top 5 pizzas based on order count.
        $topItems = (clone $baseQuery)
            ->select('pizza_name')
            ->selectRaw('count(*) as order_count')
            ->selectRaw(
                'SUM(CASE WHEN status <> ? THEN pizza_price ELSE 0 END) as total_sales',
                ['Cancelled']
            )
            ->groupBy('pizza_name')
            ->orderByDesc('order_count')
            ->limit(5)
            ->get();

        // Return all the report date.
        return [
            'total_orders'  => $totalOrders,
            'total_sales'   => (float) $totalSales,
            'status_counts' => $statusCounts,
            'orders_per_day'=> $ordersPerDay,
            'top_items'     => $topItems,
        ];
    }

    /**
     * Apply inclusive date filters as index-friendly half-open timestamp ranges.
     */
    private function applyDateRange(Builder $query, ?string $fromDate, ?string $toDate): void
    {
        if ($fromDate !== null) {
            $query->where('created_at', '>=', Carbon::parse($fromDate)->startOfDay());
        }

        if ($toDate !== null) {
            $query->where('created_at', '<', Carbon::parse($toDate)->addDay()->startOfDay());
        }
    }
}
