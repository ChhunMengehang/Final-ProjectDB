<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* 🌈 Background */
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            font-family: 'Nunito', sans-serif;
        }

        /* 🧊 Glass Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;

            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            border-right: 1px solid rgba(255, 255, 255, 0.2);
            padding: 20px;
        }

        /* Brand */
        .sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Links */
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;

            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 8px;

            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: rgba(255,255,255,0.25);
            color: #fff;
        }

        /* Main */
        .main-content {
            margin-left: 260px;
        }

        /* Topbar glass */
        .topbar {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding: 12px 20px;
            color: white;
        }

        /* Cards glass effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);

            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 16px;
            color: white;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<a href="{{ route('home') }}" class="brand text-decoration-none">
    <i class="bi bi-kanban-fill"></i>
    Todo-List
</a>

    @auth
<a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
    <i class="bi bi-house"></i>
    Home
</a>

<a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
    <i class="bi bi-folder2-open"></i>
    Categories
</a>

<a href="{{ route('tasks.index') }}" class="nav-link d-flex justify-content-between align-items-center text-white">
    <div>
        <i class="bi bi-check2-square me-2"></i> Tasks
    </div>
    @if(isset($globalPendingTasksCount) && $globalPendingTasksCount > 0)
        <span class="badge rounded-pill bg-light text-dark px-2 py-1" style="font-size: 0.75rem;">
            {{ $globalPendingTasksCount }}
        </span>
    @endif
</a>

    @endauth

</div>


<!-- MAIN -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <div class="text-white fw-bold">
            Dashboard
        </div>

        <div>

            @guest
                <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Register</a>
            @else

                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->name }}
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            @endguest

        </div>

    </div>

    <!-- CONTENT -->
    <div class="container-fluid p-4">

        @yield('content')

    </div>

</div>

</body>
</html>