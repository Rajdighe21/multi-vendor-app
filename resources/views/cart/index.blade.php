@extends('layouts.app')
@section('title', 'My Cart')

@section('content')
<h2 class="mb-4">My Cart</h2>

@if($groupedCart->isEmpty())
    <div class="alert alert-info">
        Your cart is empty. <a href="{{ route('products.index') }}">Continue shopping</a>
    </div>
@else
    <div class="row">
        <div class="col-lg-8">
            @foreach($groupedCart as $vendorId => $items)
                @php $vendor = $items->first()->product->vendor; @endphp
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-shop"></i> {{ $vendor->name }}
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th width="130">Qty</th>
                                    <th>Subtotal</th>
                                    <th width="50"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr id="cart-row-{{ $item->id }}">
                                    <td>
                                        <strong>{{ $item->product->name }}</strong><br>
                                        <small class="text-muted">₹{{ number_format($item->product->price, 2) }} each</small>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary btn-qty-dec" data-id="{{ $item->id }}">-</button>
                                            <input type="number" class="form-control text-center qty-field"
                                                   id="qty-{{ $item->id }}"
                                                   value="{{ $item->quantity }}"
                                                   min="1" max="{{ $item->product->stock }}"
                                                   data-id="{{ $item->id }}"
                                                   data-price="{{ $item->product->price }}">
                                            <button class="btn btn-outline-secondary btn-qty-inc" data-id="{{ $item->id }}" data-max="{{ $item->product->stock }}">+</button>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="subtotal-{{ $item->id }}">
                                            ₹{{ number_format($item->product->price * $item->quantity, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger btn-remove" data-id="{{ $item->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 80px;">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Total:</span>
                        <strong class="text-success" id="cart-total">₹{{ number_format($total, 2) }}</strong>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" id="payment-method">
                            <option value="simulated">Simulated (Test)</option>
                            <option value="upi">UPI</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="cod">Cash on Delivery</option>
                        </select>
                    </div>
                    <button class="btn btn-success w-100" id="btn-checkout">
                        <i class="bi bi-bag-check"></i> Place Order
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
// --- Quantity decrement ---
$(document).on('click', '.btn-qty-dec', function () {
    const id  = $(this).data('id');
    const inp = $('#qty-' + id);
    const val = parseInt(inp.val());
    if (val > 1) { inp.val(val - 1).trigger('change'); }
});

// --- Quantity increment ---
$(document).on('click', '.btn-qty-inc', function () {
    const id  = $(this).data('id');
    const max = $(this).data('max');
    const inp = $('#qty-' + id);
    const val = parseInt(inp.val());
    if (val < max) { inp.val(val + 1).trigger('change'); }
});

// --- Quantity change (debounced) ---
let qtyTimer;
$(document).on('change', '.qty-field', function () {
    clearTimeout(qtyTimer);
    const id  = $(this).data('id');
    const qty = $(this).val();
    qtyTimer = setTimeout(() => updateCart(id, qty), 400);
});

function updateCart(cartItemId, quantity) {
    $.ajax({
        url: '{{ route("cart.update") }}',
        method: 'POST',
        data: { cart_item_id: cartItemId, quantity: quantity },
        success: function (res) {
            $('.subtotal-' + cartItemId).text('₹' + res.subtotal);
            $('#cart-total').text('₹' + res.total);
            showToast(res.message, 'success');
        },
        error: function (xhr) {
            showToast(xhr.responseJSON?.message || 'Update failed.', 'danger');
        }
    });
}

// --- Remove item ---
$(document).on('click', '.btn-remove', function () {
    const id = $(this).data('id');
    if (!confirm('Remove this item?')) return;

    $.ajax({
        url: '{{ route("cart.remove") }}',
        method: 'POST',
        data: { cart_item_id: id },
        success: function (res) {
            $('#cart-row-' + id).fadeOut(300, function () { $(this).remove(); });
            $('#cart-total').text('₹' + res.total);
            updateCartBadge(res.cart_count);
            showToast(res.message, 'success');
        },
        error: function (xhr) {
            showToast(xhr.responseJSON?.message || 'Remove failed.', 'danger');
        }
    });
});

// --- Checkout ---
$('#btn-checkout').on('click', function () {
    const btn    = $(this);
    const method = $('#payment-method').val();

    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Processing...');

    $.ajax({
        url: '{{ route("checkout.process") }}',
        method: 'POST',
        data: { payment_method: method },
        success: function (res) {
            showToast(res.message, 'success');
            setTimeout(() => { window.location.href = '{{ route("checkout.success") }}'; }, 1500);
        },
        error: function (xhr) {
            const msg = xhr.responseJSON?.message || 'Checkout failed.';
            showToast(msg, 'danger');
            btn.prop('disabled', false).html('<i class="bi bi-bag-check"></i> Place Order');
        }
    });
});
</script>
@endpush