@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<h2 class="mb-4">My Orders</h2>
@forelse($orders as $order)
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <div>
                <h6>Order #{{ $order->id }} — {{ $order->vendor->name }}</h6>
                <small class="text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</small>
            </div>
            <div class="text-end">
                <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                    {{ ucfirst($order->status) }}
                </span>
                <div class="mt-1 fw-bold text-success">₹{{ number_format($order->total_amount, 2) }}</div>
            </div>
        </div>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary mt-2">View Details</a>
    </div>
</div>
@empty
    <div class="alert alert-info">No orders yet. <a href="{{ route('products.index') }}">Start shopping!</a></div>
@endforelse
{{ $orders->links() }}
@endsection