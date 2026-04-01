@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h5 class="mb-0">Order #{{ $order->id }} — {{ $order->vendor->name }}</h5></div>
            <div class="card-body">
                <table class="table">
                    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>₹{{ number_format($item->product_price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end fw-bold">Total</td><td class="fw-bold text-success">₹{{ number_format($order->total_amount, 2) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6>Order Info</h6>
                <p class="mb-1"><strong>Status:</strong> <span class="badge bg-warning">{{ ucfirst($order->status) }}</span></p>
                <p class="mb-1"><strong>Placed:</strong> {{ $order->created_at->format('d M Y') }}</p>
                <p class="mb-1"><strong>Vendor:</strong> {{ $order->vendor->name }}</p>
            </div>
        </div>
        @if($order->payment)
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Payment Info</h6>
                <p class="mb-1"><strong>Status:</strong> <span class="badge bg-success">{{ ucfirst($order->payment->status) }}</span></p>
                <p class="mb-1"><strong>Method:</strong> {{ ucfirst($order->payment->payment_method) }}</p>
                <p class="mb-1"><strong>Txn ID:</strong> {{ $order->payment->transaction_id }}</p>
                <p class="mb-0"><strong>Paid At:</strong> {{ $order->payment->paid_at?->format('d M Y h:i A') }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection