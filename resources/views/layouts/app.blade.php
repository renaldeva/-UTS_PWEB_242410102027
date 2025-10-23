<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kyuuto Mochi @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <aside class="main-sidebar p-3" style="width:250px;">
            <div class="brand-link">
                <i class="fa-solid fa-store"></i> Kyuuto Mochi
            </div>
            <nav class="mt-3">
                <ul class="nav flex-column">
                    <li class="nav-item mb-1">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="fa fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('pengelolaan') }}" class="nav-link {{ request()->is('pengelolaan') ? 'active' : '' }}">
                            <i class="fa fa-boxes me-2"></i> Pengelolaan
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('profile') }}" class="nav-link {{ request()->is('profile') ? 'active' : '' }}">
                            <i class="fa fa-user me-2"></i> Profile
                        </a>
                    </li>
                    <div class="logout-container text-center mt-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-logout">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </ul>
            </nav>
        </aside>
        <div class="flex-grow-1">
            @include('components.navbar')
            <div class="content-wrapper">
                @yield('content')
            </div>
            @include('components.footer')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
