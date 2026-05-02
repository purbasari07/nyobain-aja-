<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BengkelKu Dashboard</title>
    
    <!-- FAVICON -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><defs><linearGradient id=%22g%22 x1=%220%%22 y1=%220%%22 x2=%22100%%22 y2=%22100%%22><stop offset=%220%%22 stop-color=%22%231245cc%22/><stop offset=%22100%%22 stop-color=%22%2300cfff%22/></linearGradient></defs><rect width=%22100%22 height=%22100%22 rx=%2225%22 fill=%22url(%23g)%22/><text y=%2250%22 x=%2250%22 font-size=%2260%22 dominant-baseline=%22central%22 text-anchor=%22middle%22>🔧</text></svg>">

    <!-- MAZER CSS -->
    <link rel="stylesheet" href="{{ asset('template/mazer/dist/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('template/mazer/dist/assets/compiled/css/iconly.css') }}">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        #main { transition: margin-left .3s ease; }
    </style>
    @yield('styles')
</head>

<body>

<div id="app">

    <!-- SIDEBAR -->
    <div id="sidebar">
        <div class="sidebar-wrapper active">

            <div class="sidebar-header">
                <h4>🔧 BengkelKu</h4>
                @auth
                <small style="opacity:.6;font-size:11px;display:block;margin-top:4px;">
                    {{ ucfirst(auth()->user()->role) }} &bull; {{ auth()->user()->name }}
                </small>
                @endauth
            </div>

            <div class="sidebar-menu">
                <ul class="menu">

                    <li class="sidebar-title">Menu</li>

                    {{-- Dashboard: admin, owner, kasir, mekanik --}}
                    @if(in_array(auth()->user()->role, ['admin', 'owner', 'kasir', 'mekanik']))
                    <li class="sidebar-item {{ request()->is('admin') || request()->is('dashboard') ? 'active' : '' }}">
                        <a href="/dashboard" class="sidebar-link">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @endif

                    {{-- User Management: admin, owner --}}
                    @if(in_array(auth()->user()->role, ['admin', 'owner']))
                    <li class="sidebar-item {{ request()->is('user*') ? 'active' : '' }}">
                        <a href="/user" class="sidebar-link">
                            <i class="bi bi-people-fill"></i>
                            <span>Manajemen User</span>
                        </a>
                    </li>
                    @endif

                    {{-- Booking: admin, mekanik, kasir, owner, customer --}}
                    @if(in_array(auth()->user()->role, ['admin', 'mekanik', 'kasir', 'owner', 'customer']))
                    <li class="sidebar-item {{ request()->is('booking*') ? 'active' : '' }}">
                        <a href="/booking" class="sidebar-link">
                            <i class="bi bi-calendar-check-fill"></i>
                            <span>Booking</span>
                        </a>
                    </li>
                    @endif

                    {{-- Vehicle: admin, mekanik, customer --}}
                    @if(in_array(auth()->user()->role, ['admin', 'mekanik', 'customer']))
                    <li class="sidebar-item {{ request()->is('vehicle*') ? 'active' : '' }}">
                        <a href="/vehicle" class="sidebar-link">
                            <i class="bi bi-car-front-fill"></i>
                            <span>Kendaraan</span>
                        </a>
                    </li>
                    @endif

                    {{-- Services: admin, mekanik (mekanik read-only via view) --}}
                    @if(in_array(auth()->user()->role, ['admin', 'mekanik']))
                    <li class="sidebar-item {{ request()->is('services*') ? 'active' : '' }}">
                        <a href="/services" class="sidebar-link">
                            <i class="bi bi-wrench-adjustable"></i>
                            <span>Services</span>
                        </a>
                    </li>
                    @endif

                    {{-- Transaksi: admin, kasir, owner, customer --}}
                    @if(in_array(auth()->user()->role, ['admin', 'kasir', 'owner', 'customer']))
                    <li class="sidebar-item {{ request()->is('transaksi*') ? 'active' : '' }}">
                        <a href="/transaksi" class="sidebar-link">
                            <i class="bi bi-receipt-cutoff"></i>
                            <span>Transaksi</span>
                        </a>
                    </li>
                    @endif

                    {{-- Pembayaran: admin, kasir --}}
                    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
                    <li class="sidebar-item {{ request()->is('payment*') ? 'active' : '' }}">
                        <a href="/payment" class="sidebar-link">
                            <i class="bi bi-cash-stack"></i>
                            <span>Pembayaran</span>
                        </a>
                    </li>
                    @endif

                    {{-- Sparepart: admin only --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="sidebar-item {{ request()->is('sparepart*') ? 'active' : '' }}">
                        <a href="/sparepart" class="sidebar-link">
                            <i class="bi bi-gear-fill"></i>
                            <span>Sparepart</span>
                        </a>
                    </li>
                    @endif

                    <li class="sidebar-title">Akun</li>

                    <li class="sidebar-item">
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <a href="#" class="sidebar-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </form>
                    </li>

                </ul>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
            <!-- Custom toggle for desktop -->
            <a href="#" class="desktop-toggle d-none d-xl-block" style="color: var(--bs-body-color);">
                <i class="bi bi-list fs-3"></i>
            </a>
        </header>

        <div class="page-content p-4 pt-0">

            <!-- ISI HALAMAN -->
            @yield('content')

        </div>
    </div>

</div>

<!-- MAZER JS -->
<script src="{{ asset('template/mazer/dist/assets/compiled/js/app.js') }}"></script>
<script>
    document.querySelector('.desktop-toggle').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('sidebar').classList.toggle('active');
        if (window.innerWidth >= 1200) {
            // Mazer default behavior on desktop is active.
            // If active is removed, it hides. We might need to adjust #main margin.
            let main = document.getElementById('main');
            if (document.getElementById('sidebar').classList.contains('active')) {
                main.style.marginLeft = '300px';
            } else {
                main.style.marginLeft = '0';
            }
        }
    });
</script>

@yield('scripts')

</body>
</html>