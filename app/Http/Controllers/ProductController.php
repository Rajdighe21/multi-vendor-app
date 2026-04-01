<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vendor;
use App\Services\CartService;

class ProductController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $products = Product::with('vendor')
                           ->where('is_active', true)
                           ->where('stock', '>', 0)
                           ->paginate(12);

        $vendors    = Vendor::where('is_active', true)->get();
        $cartCount  = $this->cartService->getCartCount();

        return view('products.index', compact('products', 'vendors', 'cartCount'));
    }
}