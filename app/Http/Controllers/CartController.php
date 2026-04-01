<?php
namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $groupedCart = $this->cartService->getGroupedCart();
        $total       = $this->cartService->getCartTotal();
        $cartCount   = $this->cartService->getCartCount();

        return view('cart.index', compact('groupedCart', 'total', 'cartCount'));
    }

    public function add(AddToCartRequest $request)
    {
        $result = $this->cartService->addItem(
            $request->product_id,
            $request->quantity ?? 1
        );

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function update(UpdateCartRequest $request)
    {
        $result = $this->cartService->updateItem(
            $request->cart_item_id,
            $request->quantity
        );

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    
    public function remove(Request $request)
    {
        $request->validate(['cart_item_id' => 'required|exists:cart_items,id']);

        $result = $this->cartService->removeItem($request->cart_item_id);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function count()
    {
        return response()->json(['count' => $this->cartService->getCartCount()]);
    }
}