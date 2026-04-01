<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['vendor', 'items', 'payment'])
                       ->where('user_id', Auth::id())
                       ->latest()
                       ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['vendor', 'items.product', 'payment', 'user']);

        return view('orders.show', compact('order'));
    }
}