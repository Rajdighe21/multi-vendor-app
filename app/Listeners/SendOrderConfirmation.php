<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Support\Facades\Log;


class SendOrderConfirmation
{
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->load(['user', 'vendor', 'items']);

        Log::info("ORDER PLACED EMAIL", [
            'to'         => $order->user->email,
            'order_id'   => $order->id,
            'vendor'     => $order->vendor->name,
            'total'      => '₹' . number_format($order->total_amount, 2),
            'items_count'=> $order->items->count(),
        ]);

    }
}