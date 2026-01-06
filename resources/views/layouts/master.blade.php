<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        /* Body and font */
        body {
            min-height: 100vh;
            overflow-x: hidden;
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            width: 220px;
            position: fixed;
            top: 56px;
            /* navbar height */
            left: 0;
            background-color: #fff;
            border-right: 1px solid #ddd;
            padding-top: 1rem;
            box-shadow: 2px 0 12px rgb(0 0 0 / 0.05);
            transition: width 0.3s ease, background-color 0.3s ease;
            z-index: 1020;
            /* Fade in */
            opacity: 0;
            animation: fadeInSidebar 0.5s forwards;
            animation-delay: 0.3s;
        }

        @keyframes fadeInSidebar {
            to {
                opacity: 1;
            }
        }

        .sidebar a {
            padding: 14px 24px;
            display: block;
            color: #555;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            text-transform: capitalize;
            border-radius: 0 4px 4px 0;
            position: relative;
            /* Slide from left on hover */
            will-change: transform;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #e7f1ff;
            color: #0d6efd;
            /* Bootstrap primary */
            border-left: 4px solid #0d6efd;
            padding-left: 20px;
            font-weight: 600;
            box-shadow: inset 3px 0 6px rgb(13 110 253 / 0.3);
            transform: translateX(5px);
        }

        /* Main content */
        .main-content {
            margin-left: 220px;
            padding: 80px 30px 30px 30px;
            min-height: calc(100vh - 56px);
            background: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 8px 24px rgb(0 0 0 / 0.07);
            transition: margin-left 0.3s ease, box-shadow 0.3s ease;
            color: #212529;

            /* Fade and slight move up */
            opacity: 0;
            animation: fadeInContent 0.6s forwards;
        }

        @keyframes fadeInContent {
            to {
                opacity: 1;
                transform: translateY(0);
            }

            from {
                opacity: 0;
                transform: translateY(10px);
            }
        }

        /* Navbar */
        .navbar {
            height: 56px;
            background-color: #fff !important;
            box-shadow: 0 2px 10px rgb(0 0 0 / 0.1);
            z-index: 1030;
            color: #212529;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #0d6efd !important;
            /* subtle scale on hover */
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar .form-control {
            width: 300px;
            transition: box-shadow 0.3s ease;
            border: 1px solid #ced4da;
            background: #f8f9fa;
            color: #495057;
        }

        .navbar .form-control:focus {
            box-shadow: 0 0 8px #0d6efd;
            border-color: #0d6efd;
            background: #fff;
            color: #212529;
        }

        /* Dropdown profile link */
        .dropdown-toggle {
            color: #495057 !important;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .dropdown-toggle:hover {
            color: #0d6efd !important;
        }

        .dropdown-menu {
            box-shadow: 0 0.5rem 1rem rgb(0 0 0 / 0.15);
            transition: opacity 0.3s ease;
        }

        /* Button styles inside dropdown */
        .dropdown-menu button.dropdown-item.text-danger:hover {
            background-color: #dc3545;
            color: white;
        }

        /* Responsive */
        @media (max-width: 767.98px) {
            .sidebar {
                width: 60px;
                border-right: none;
                box-shadow: none;
                background-color: #f8f9fa;
                animation: none;
                opacity: 1;
            }

            .sidebar a {
                padding: 14px 12px;
                font-size: 0;
                color: #6c757d;
                transition: none;
                transform: none !important;
            }

            .sidebar a::before {
                content: attr(data-tooltip);
                position: absolute;
                left: 60px;
                top: 14px;
                background: #fff;
                color: #212529;
                padding: 4px 10px;
                border-radius: 4px;
                white-space: nowrap;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s;
                font-size: 0.85rem;
                box-shadow: 0 2px 10px rgb(0 0 0 / 0.1);
            }

            .sidebar a:hover::before {
                opacity: 1;
            }

            .main-content {
                margin-left: 60px;
                padding: 80px 15px 15px 15px;
                animation: none;
                opacity: 1;
                transform: none;
            }

            .navbar .form-control {
                width: 150px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <!-- ✅ Top Navbar -->
    <nav class="navbar navbar-dark fixed-top px-3">
        <a class="navbar-brand" href="#">🛍️ Admin Dashboard</a>

        <form class="d-flex ms-auto me-3">
            <input class="form-control form-control-sm" type="search" placeholder="Search..." aria-label="Search" />
        </form>

        <div class="dropdown">
            <a class="text-white text-decoration-none dropdown-toggle" href="#" id="profileDropdown" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                👤 Admin
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                <li><a class="dropdown-item" href="#">Change Password</a></li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <!-- ✅ Sidebar Navigation -->
    <div class="sidebar">
        <a href="{{ route('dashboard.home') }}" data-tooltip="Home" class="{{ request()->routeIs('dashboard.home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('dashboard.categories') }}" data-tooltip="Categories" class="{{ request()->routeIs('dashboard.categories') ? 'active' : '' }}">Categories</a>
        <a href="{{ route('dashboard.product') }}" data-tooltip="Products" class="{{ request()->routeIs('dashboard.product') ? 'active' : '' }}">Products</a>
        <a href="{{ route('dashboard.users') }}" data-tooltip="Users" class="{{ request()->routeIs('dashboard.users') ? 'active' : '' }}">Users</a>
        <a href="{{ route('dashboard.order') }}" data-tooltip="Orders" class="{{ request()->routeIs('dashboard.order') ? 'active' : '' }}">Orders</a>
    </div>

    <!-- ✅ Main Content Area -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- ✅ Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>