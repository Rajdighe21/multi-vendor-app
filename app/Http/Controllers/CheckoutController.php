<?php
namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkoutService) {}

    // AJAX: Process checkout
    public function process(CheckoutRequest $request)
    {
        $result = $this->checkoutService->process($request->payment_method);

        if ($result['success']) {
            session(['last_order_ids' => $result['order_ids']]);
        }

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function success()
    {
        $orderIds = session('last_order_ids', []);
        return view('checkout.success', compact('orderIds'));
    }
}