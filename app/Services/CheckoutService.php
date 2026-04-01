<?php
namespace App\Services;

use App\Events\OrderPlaced;
use App\Events\PaymentSucceeded;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(private CartService $cartService) {}

    public function process(string $paymentMethod = 'simulated'): array
    {
        $groupedCart = $this->cartService->getGroupedCart();

        if ($groupedCart->isEmpty()) {
            return ['success' => false, 'message' => 'Your cart is empty.'];
        }

        // Step 1: Validate all stock before doing anything
        $stockErrors = $this->validateStock($groupedCart);
        if (!empty($stockErrors)) {
            return ['success' => false, 'message' => 'Stock issues: ' . implode(', ', $stockErrors)];
        }

        DB::beginTransaction();
        try {
            $orders = [];

            // Step 2: Create an Order per vendor
            foreach ($groupedCart as $vendorId => $items) {
                $total = $items->sum(fn($item) => $item->product->price * $item->quantity);

                $order = Order::create([
                    'user_id'      => Auth::id(),
                    'vendor_id'    => $vendorId,
                    'total_amount' => $total,
                    'status'       => 'processing',
                ]);

                // Step 3: Create Order Items + Deduct Stock
                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id'      => $order->id,
                        'product_id'    => $item->product_id,
                        'product_name'  => $item->product->name,
                        'product_price' => $item->product->price,
                        'quantity'      => $item->quantity,
                        'subtotal'      => $item->product->price * $item->quantity,
                    ]);

                    // Deduct stock with lock (race condition protection)
                    Product::where('id', $item->product_id)
                           ->lockForUpdate()
                           ->decrement('stock', $item->quantity);
                }

                // Step 4: Create Payment (simulated as paid)
                $payment = Payment::create([
                    'order_id'       => $order->id,
                    'amount'         => $total,
                    'status'         => 'paid',
                    'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
                    'payment_method' => $paymentMethod,
                    'paid_at'        => now(),
                ]);

                // Step 5: Fire Events
                event(new OrderPlaced($order));
                event(new PaymentSucceeded($payment));

                $orders[] = $order->id;
            }

            // Step 6: Clear the cart
            $this->cartService->clearCart();

            DB::commit();

            return [
                'success'   => true,
                'message'   => 'Checkout successful! ' . count($orders) . ' order(s) placed.',
                'order_ids' => $orders,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => 'Checkout failed: ' . $e->getMessage()];
        }
    }

    private function validateStock(\Illuminate\Support\Collection $groupedCart): array
    {
        $errors = [];
        foreach ($groupedCart as $items) {
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (!$product || $product->stock < $item->quantity) {
                    $available = $product ? $product->stock : 0;
                    $errors[] = "'{$item->product->name}' only has {$available} units left.";
                }
            }
        }
        return $errors;
    }
}