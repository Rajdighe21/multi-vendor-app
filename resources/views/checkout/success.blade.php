@extends('layouts.app')
@section('title', 'Order Placed!')

@section('content')
<div class="text-center py-5">
    <div class="display-1 text-success">✅</div>
    <h2 class="mt-3">Order Placed Successfully!</h2>
    <p class="text-muted">{{ count($orderIds) }} order(s) have been created and payment confirmed.</p>
    <div class="d-flex gap-3 justify-content-center mt-4">
        <a href="{{ route('orders.index') }}" class="btn btn-primary">View My Orders</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Continue Shopping</a>
    </div>
</div>
@endsection