@extends('layouts.app')
@section('title', 'Admin — All Orders')

@section('content')
<h2 class="mb-4">All Orders (Admin)</h2>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-3">
        <select name="vendor_id" class="form-select">
            <option value="">All Vendors</option>
            @foreach($vendors as $v)
                <option value="{{ $v->id }}" {{ request('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="user_id" class="form-select">
            <option value="">All Customers</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            @foreach(['pending','processing','completed','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
    <div class="col-md-2">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>#ID</th><th>Customer</th><th>Vendor</th><th>Total</th><th>Status</th><th>Payment</th><th>Date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->vendor->name }}</td>
                <td>₹{{ number_format($order->total_amount, 2) }}</td>
                <td>
                    <select class="form-select form-select-sm status-select" data-id="{{ $order->id }}" style="width:130px">
                        @foreach(['pending','processing','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    @if($order->payment)
                        <span class="badge bg-{{ $order->payment->status === 'paid' ? 'success' : 'secondary' }}">
                            {{ ucfirst($order->payment->status) }}
                        </span>
                    @else
                        <span class="badge bg-light text-dark">N/A</span>
                    @endif
                </td>
                <td>{{ $order->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a>
                </td>
            </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links() }}
@endsection

@push('scripts')
<script>
$(document).on('change', '.status-select', function () {
    const orderId = $(this).data('id');
    const status  = $(this).val();

    $.ajax({
        url: `/admin/orders/${orderId}/status`,
        method: 'POST',
        data: { status: status },
        success: function (res) {
            showToast(res.message, 'success');
        },
        error: function (xhr) {
            showToast(xhr.responseJSON?.message || 'Status update failed.', 'danger');
        }
    });
});
</script>
@endpush