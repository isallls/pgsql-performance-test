<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts: Inter (Standar Modern UI) --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary" style="font-family: 'Inter', sans-serif;">

    {{-- WRAPPER: Flex container memenuhi layar & overflow hidden --}}
    <div class="d-flex vh-100 overflow-hidden">

        {{-- SIDEBAR --}}
        {{-- Menggunakan inline style width agar tidak perlu file CSS terpisah --}}
        <aside class="d-none d-md-flex flex-column bg-white border-end shadow-sm" style="width: 260px; min-width: 260px;">

            {{-- Logo Area --}}
            <div class="d-flex align-items-center px-4 py-3 border-bottom" style="min-height: 70px;">
                <a href="/" class="text-decoration-none d-flex align-items-center gap-2 text-dark">
                    <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="fa fa-layer-group fa-sm"></i>
                    </div>
                    <span class="fs-5 fw-bold tracking-tight">MY APP</span>
                </a>
            </div>

            {{-- Navigation Links --}}
            <nav class="flex-grow-1 overflow-auto p-3">
                <ul class="nav nav-pills flex-column gap-1">

                    {{-- Section Label --}}
                    <li class="nav-item">
                        <span class="text-uppercase text-secondary fw-bold small px-3 mb-2 d-block mt-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">Main Menu</span>
                    </li>

                    {{-- Dashboard Link --}}
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center gap-3 px-3 text-secondary hover-bg-light">
                            <i class="fa fa-home fa-fw"></i>
                            <span class="fw-medium">Dashboard</span>
                        </a>
                    </li>

                    {{-- Products Link (Active State Modern: Background Biru Muda, Teks Biru Tua) --}}
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}"
                           class="nav-link d-flex align-items-center gap-3 px-3 {{ request()->routeIs('products.*') ? 'bg-primary-subtle text-primary fw-bold' : 'text-secondary' }}">
                            <i class="fa fa-box fa-fw"></i>
                            <span>Products</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}"
                           class="nav-link d-flex align-items-center gap-3 px-3 {{ request()->routeIs('categories.*') ? 'bg-primary-subtle text-primary fw-bold' : 'text-secondary' }}">
                            <i class="fa fa-box fa-fw"></i>
                            <span>categories</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center gap-3 px-3 text-secondary">
                            <i class="fa fa-users fa-fw"></i>
                            <span class="fw-medium">Customers</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <hr class="my-3 border-light-subtle">
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex align-items-center gap-3 px-3 text-secondary">
                            <i class="fa fa-cog fa-fw"></i>
                            <span class="fw-medium">Settings</span>
                        </a>
                    </li>
                </ul>
            </nav>

            {{-- User Profile --}}
            <div class="p-3 border-top bg-white">
                <div class="d-flex align-items-center gap-3 p-2 rounded-3 hover-bg-light cursor-pointer">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D6EFD&color=fff" class="rounded-circle shadow-sm" width="40" height="40" alt="User">
                    <div class="lh-1">
                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">Administrator</h6>
                        <small class="text-secondary" style="font-size: 0.75rem;">admin@app.com</small>
                    </div>
                    <div class="ms-auto">
                        <i class="fa fa-chevron-right text-secondary" style="font-size: 0.8rem;"></i>
                    </div>
                </div>
            </div>
        </aside>

        {{-- MAIN CONTENT WRAPPER --}}
        <div class="d-flex flex-column flex-grow-1 h-100 overflow-hidden">

            {{-- TOP NAVBAR --}}
            <header class="bg-white border-bottom px-4 d-flex align-items-center justify-content-between shadow-sm z-1" style="min-height: 70px;">

                <div class="d-flex align-items-center gap-3">
                    {{-- Mobile Toggle --}}
                    <button class="btn btn-light border-0 d-md-none text-secondary">
                        <i class="fa fa-bars fs-5"></i>
                    </button>

                    {{-- Breadcrumb / Title --}}
                    <div>
                        <h1 class="h5 fw-bold text-dark mb-0 d-none d-sm-block">
                            @yield('subtitle', 'Overview')
                        </h1>
                    </div>
                </div>

                {{-- Right Actions --}}
                <div class="d-flex align-items-center gap-3">

                    {{-- Search (Optional Visual) --}}
                    <div class="d-none d-lg-block position-relative me-2">
                        <input type="text" class="form-control bg-light border-0 rounded-pill ps-5 py-2" placeholder="Search..." style="font-size: 0.9rem; width: 250px;">
                        <i class="fa fa-search text-secondary position-absolute top-50 start-0 translate-middle-y ms-3"></i>
                    </div>

                    {{-- Notification --}}
                    <button class="btn btn-light rounded-circle position-relative border-0" style="width: 40px; height: 40px;">
                        <i class="fa fa-bell text-secondary"></i>
                        <span class="position-absolute top-0 start-75 translate-middle p-1 bg-danger border border-light rounded-circle">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    </button>

                    <div class="vr h-50 my-auto text-secondary opacity-25"></div>

                    {{-- Logout --}}
                    <a href="#" class="btn btn-white text-danger fw-medium btn-sm d-flex align-items-center gap-2">
                        <i class="fa fa-sign-out-alt"></i>
                        <span class="d-none d-sm-inline">Logout</span>
                    </a>
                </div>
            </header>

            {{-- CONTENT AREA --}}
            <main class="flex-grow-1 overflow-auto bg-body-tertiary p-4 p-md-5">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
