<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MultiVendor Shop')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">🛒 MultiShop</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            @auth
                <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm position-relative">
                    <i class="bi bi-cart3"></i>
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="cart-count-badge">
                        {{ app(\App\Services\CartService::class)->getCartCount() }}
                    </span>
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-light btn-sm">My Orders</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-warning btn-sm">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<main class="container my-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</main>

<!-- Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="ajaxToast" class="toast align-items-center text-white border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="ajaxToastMsg"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    // Global AJAX setup — attach CSRF token to every request
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    function showToast(message, type = 'success') {
        const toastEl = $('#ajaxToast');
        toastEl.removeClass('bg-success bg-danger bg-warning').addClass('bg-' + type);
        $('#ajaxToastMsg').text(message);
        const toast = new bootstrap.Toast(toastEl[0], { delay: 3000 });
        toast.show();
    }

    function updateCartBadge(count) {
        $('#cart-count-badge').text(count);
    }
</script>
@stack('scripts')
</body>
</html>