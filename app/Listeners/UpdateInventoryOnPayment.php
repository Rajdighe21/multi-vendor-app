<?php
namespace App\Listeners;


use App\Events\PaymentSucceeded;
use Illuminate\Support\Facades\Log;

class UpdateInventoryOnPayment
{
    public function handle(PaymentSucceeded $event): void
    {
        $payment = $event->payment->load('order.items.product');

        Log::info("PAYMENT SUCCEEDED", [
            'order_id'       => $payment->order_id,
            'transaction_id' => $payment->transaction_id,
            'amount'         => '₹' . number_format($payment->amount, 2),
        ]);
    }
}


?>