<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('hypo.app_name'))</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @yield('css')
</head>

<body>
    <div class="wrapper">

        <!-- SIDEBAR -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3 class="text-white">
                    <i class="fas fa-chart-line"></i> {{ config('hypo.app_name') }}
                </h3>
            </div>

            @php
                $role = Auth::user()->role ?? null;
            @endphp

            <ul class="nav flex-column">

                {{-- MENU ADMIN --}}
                @if ($role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ url('/dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customers*') ? 'active' : '' }}"
                            href="{{ route('customers.index') }}">
                            <i class="fas fa-users"></i> Data Pelanggan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('orders*') ? 'active' : '' }}"
                            href="{{ route('orders.index') }}">
                            <i class="fas fa-shopping-cart"></i> Data Pemesanan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('clustering*') ? 'active' : '' }}"
                            href="{{ url('/clustering') }}">
                            <i class="fas fa-network-wired"></i> Analisis K-Means
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}"
                            href="{{ url('/users') }}">
                            <i class="fas fa-user-cog"></i> Kelola User
                        </a>
                    </li>
                @endif


                {{-- MENU GUDANG --}}
                @if ($role === 'gudang')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('gudang*') && !request()->is('tintas*') ? 'active' : '' }}"
                            href="{{ url('/gudang') }}">
                            <i class="fas fa-warehouse"></i> Stok Kaos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('tintas*') ? 'active' : '' }}"
                            href="{{ url('/tintas') }}">
                            <i class="fas fa-fill-drip"></i> Tinta Sablon
                        </a>
                    </li>
                @endif


                {{-- MENU OWNER --}}
                @if ($role === 'owner')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('owner/dashboard*') ? 'active' : '' }}"
                            href="{{ url('/owner/dashboard') }}">
                            <i class="fas fa-chart-line"></i> Dashboard Owner
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('owner/report*') ? 'active' : '' }}"
                            href="{{ url('/owner/report') }}">
                            <i class="fas fa-file-alt"></i> Laporan Owner
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('owner/clustering*') ? 'active' : '' }}"
                            href="{{ url('/owner/clustering') }}">
                            <i class="fas fa-network-wired"></i> Analisis K-Means
                        </a>
                    </li>
                @endif


                <!-- LOGOUT -->
                <li class="nav-divider"></li>

                <li class="nav-item">
                    <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-start w-100">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>

            </ul>
        </nav>



        <!-- MAIN CONTENT -->
        <div class="main-content">

            <!-- NAVBAR -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <span class="navbar-brand">
                        <i class="fas fa-bars toggle-sidebar"></i>
                    </span>

                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 text-muted">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name ?? '' }}
                        </span>
                    </div>
                </div>
            </nav>
            <!-- NAVBAR END -->


            <div class="page-content">

                <!-- ALERTS -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Error:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

            </div>


            <!-- FOOTER -->
            <footer class="bg-light text-center py-3 mt-5 border-top">
                <p class="text-muted mb-0">
                    &copy; 2025 {{ config('hypo.app_name') }}. All rights reserved.
                </p>
            </footer>

        </div>

    </div>


    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="{{ asset('js/app.js') }}"></script>
    @yield('js')
</body>
</html>
