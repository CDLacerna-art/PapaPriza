<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
      // Save a new pizza order
    public function store(Request $request)
    {

    // Check if the order details are valid
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:1000',
            'pizza_name' => 'required|string|max:100',
            'message' => 'nullable|string|max:2000',
        ]);

        $pizzaName = $request->input('pizza_name');
        $product = collect(config('menu.items', []))->firstWhere('name', $pizzaName);

        if (! is_array($product) || ($product['orderable'] ?? false) !== true || ! is_numeric($product['price'] ?? null) || (float) $product['price'] <= 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'This menu item is not currently available to order.',
                    'errors' => [
                        'pizza_name' => ['This menu item is not currently available to order.'],
                    ],
                ], 422);
            }

            return back()->withErrors([
                'pizza_name' => 'This menu item is not currently available to order.',
            ]);
        }

          // Save the order under the logged-in customer
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->input('name'),
            'email' => $request->input('email'),
            'address' => $request->input('address'),
            'pizza_name' => $pizzaName,
            'pizza_price' => $product['price'],
            'message' => $request->input('message'),
            'status' => 'Pending',
        ]);

        \App\Models\ActivityLog::record(
            'created',
            'Orders',
            "Order #{$order->id} created for {$order->pizza_name} (₱" . number_format($order->pizza_price, 2) . ") by {$order->customer_name}."
        );

         // Return a success message
        return response()->json([
            'message' => 'Your order has been saved successfully!',
        ], 201);
    }
}
