@extends('layouts.app')
@section('title', 'Products')

@section('content')
<h2 class="mb-4">All Products</h2>
<div class="row g-4">
    @forelse($products as $product)
    <div class="col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <span class="badge bg-secondary mb-2">{{ $product->vendor->name }}</span>
                <h6 class="card-title">{{ $product->name }}</h6>
                <p class="text-muted small">{{ $product->description }}</p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <strong class="text-success">₹{{ number_format($product->price, 2) }}</strong>
                    <small class="text-muted">Stock: {{ $product->stock }}</small>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <div class="input-group input-group-sm">
                    <input type="number" class="form-control qty-input" value="1" min="1" max="{{ $product->stock }}">
                    <button class="btn btn-primary btn-add-cart"
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}">
                        <i class="bi bi-cart-plus"></i> Add
                    </button>
                </div>
            </div>
        </div>
    </div>
    @empty
        <div class="col-12"><div class="alert alert-info">No products available.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection

@push('scripts')
<script>
$(document).on('click', '.btn-add-cart', function () {
    const btn       = $(this);
    const productId = btn.data('product-id');
    const qty       = btn.closest('.card-footer').find('.qty-input').val();

    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.ajax({
        url: '{{ route("cart.add") }}',
        method: 'POST',
        data: { product_id: productId, quantity: qty },
        success: function (res) {
            showToast(res.message, 'success');
            updateCartBadge(res.cart_count);
        },
        error: function (xhr) {
            const msg = xhr.responseJSON?.message || 'Failed to add item.';
            showToast(msg, 'danger');
        },
        complete: function () {
            btn.prop('disabled', false).html('<i class="bi bi-cart-plus"></i> Add');
        }
    });
});
</script>
@endpush