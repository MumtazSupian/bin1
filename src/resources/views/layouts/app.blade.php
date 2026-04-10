<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fb;
            margin: 0;
        }

        .btn {
            border-radius: 8px !important;
            font-weight: 600;
            padding: 7px 20px;
            font-size: 0.875rem;
        }

        .btn-sm {
            padding: 5px 14px;
            font-size: 0.8rem;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
            border-right: 1px solid #eee;
            z-index: 1000;
        }

        .sidebar .menu-item {
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 10px;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .sidebar .menu-item.active {
            background: linear-gradient(to right, #2d8cff, #3aa0ff);
            color: white;
        }

        .sidebar .menu-item:hover:not(.active) {
            background: #f1f3f5;
        }


        .main-content {
            padding: 20px;
            transition: 0.3s;
        }


        .with-sidebar {
            margin-left: 250px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    @php

        $isLoggedIn = auth()->check() || session('logged_in');
    @endphp


    @if ($isLoggedIn)
        <div class="sidebar">
            <h4 class="fw-bold mb-4 text-primary">Syutend Mart.</h4>

            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="{{ route('produk.index') }}"
                class="menu-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                <i class="bi bi-box"></i> Produk
            </a>

            <a href="{{ route('pembelian.index') }}"
                class="menu-item {{ request()->routeIs('pembelian.*') ? 'active' : '' }}">
                <i class="bi bi-cart"></i> Pembelian
            </a>

            @if (auth()->check() ? auth()->user()->role === 'admin' : session('role') === 'admin')
                <a href="{{ route('admin.user.index') }}"
                    class="menu-item {{ request()->is('admin/user*') ? 'active' : '' }}">
                    <i class="bi bi-person"></i> User
                </a>
            @endif
        </div>
    @endif



    <div class="main-content {{ $isLoggedIn ? 'with-sidebar' : '' }}">
        @if ($isLoggedIn)
            <div class="topbar">
                <input type="text" class="form-control" style="width:250px;" placeholder="Search">

                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small">
                        {{ auth()->check() ? auth()->user()->nama : session('user_name') }}
                        ({{ auth()->check() ? auth()->user()->role : session('role') }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm rounded-pill">Logout</button>
                    </form>
                </div>
            </div>
        @endif


        @yield('content')
        @yield('scripts')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
