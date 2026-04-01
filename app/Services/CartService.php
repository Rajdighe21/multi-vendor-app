<?php
namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function getOrCreateCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }

    public function addItem(int $productId, int $quantity): array
    {
        $product = Product::findOrFail($productId);

        if (!$product->is_active) {
            return ['success' => false, 'message' => 'Product is not available.'];
        }

        $cart = $this->getOrCreateCart();

        $existingItem = CartItem::where('cart_id', $cart->id)
                                ->where('product_id', $productId)
                                ->first();

        $newQty = $existingItem ? $existingItem->quantity + $quantity : $quantity;

        if ($newQty > $product->stock) {
            return [
                'success' => false,
                'message' => "Only {$product->stock} units available in stock.",
            ];
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $productId,
                'quantity'   => $quantity,
            ]);
        }

        return [
            'success'    => true,
            'message'    => "'{$product->name}' added to cart.",
            'cart_count' => $this->getCartCount(),
        ];
    }

    public function updateItem(int $cartItemId, int $quantity): array
    {
        $cartItem = CartItem::with('product')->findOrFail($cartItemId);

        // Security: ensure item belongs to current user's cart
        $cart = $this->getOrCreateCart();
        if ($cartItem->cart_id !== $cart->id) {
            return ['success' => false, 'message' => 'Unauthorized.'];
        }

        if ($quantity > $cartItem->product->stock) {
            return [
                'success' => false,
                'message' => "Only {$cartItem->product->stock} units available.",
            ];
        }

        $cartItem->update(['quantity' => $quantity]);

        return [
            'success'  => true,
            'message'  => 'Cart updated.',
            'subtotal' => number_format($cartItem->product->price * $quantity, 2),
            'total'    => number_format($this->getCartTotal(), 2),
        ];
    }

    public function removeItem(int $cartItemId): array
    {
        $cartItem = CartItem::findOrFail($cartItemId);
        $cart     = $this->getOrCreateCart();

        if ($cartItem->cart_id !== $cart->id) {
            return ['success' => false, 'message' => 'Unauthorized.'];
        }

        $cartItem->delete();

        return [
            'success'    => true,
            'message'    => 'Item removed from cart.',
            'cart_count' => $this->getCartCount(),
            'total'      => number_format($this->getCartTotal(), 2),
        ];
    }

    public function getCartCount(): int
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        return $cart ? $cart->items()->sum('quantity') : 0;
    }

    public function getCartTotal(): float
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
        if (!$cart) return 0;
        return $cart->items->sum(fn($item) => $item->product->price * $item->quantity);
    }

    public function getGroupedCart(): \Illuminate\Support\Collection
    {
        $cart = Cart::with('items.product.vendor')->where('user_id', Auth::id())->first();
        if (!$cart) return collect([]);
        return $cart->items->groupBy(fn($item) => $item->product->vendor_id);
    }

    public function clearCart(): void
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        if ($cart) $cart->items()->delete();
    }
}