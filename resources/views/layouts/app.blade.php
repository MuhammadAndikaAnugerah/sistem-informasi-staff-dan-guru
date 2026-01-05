<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Staff dan Guru - Poliban')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
            padding: 15px 0;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar .logo i {
            margin-right: 10px;
            color: #17a2b8;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin: 10px 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            display: block;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #495057;
            padding-left: 20px;
        }

        .sidebar ul li a.active {
            background-color: #17a2b8;
            border-left: 4px solid white;
        }

        .sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            font-weight: bold;
            color: #343a40 !important;
        }

        .navbar-brand i {
            margin-right: 10px;
            color: #17a2b8;
        }

        /* Content Area */
        .content {
            flex: 1;
            padding: 30px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }

            .sidebar .logo {
                font-size: 18px;
                margin-bottom: 20px;
            }

            .sidebar ul li a span {
                display: none;
            }

            .main-content {
                margin-left: 60px;
            }

            .content {
                padding: 20px;
            }

            .navbar {
                padding: 10px 20px;
            }
        }

        /* Alert Styling */
        .alert {
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
    @stack('css')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="bi bi-book-fill"></i>
            <span>Poliban</span>
        </div>
        <ul>
            <li>
                <a href="{{ route('home') }}" class="@if(Route::currentRouteName() == 'home') active @endif">
                    <i class="bi bi-house-door"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li><strong class="d-block ps-3 pt-2 text-warning">DATA GURU & STAFF</strong></li>
            <li>
                <a href="{{ route('guru.index') }}" class="@if(Route::currentRouteName() == 'guru.index' || Route::currentRouteName() == 'guru.create' || Route::currentRouteName() == 'guru.edit') active @endif">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Guru</span>
                </a>
            </li>
            <li>
                <a href="{{ route('jabatan.index') }}" class="@if(Route::currentRouteName() == 'jabatan.index' || Route::currentRouteName() == 'jabatan.create' || Route::currentRouteName() == 'jabatan.edit') active @endif">
                    <i class="bi bi-briefcase"></i>
                    <span>Jabatan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('unit-kerja.index') }}" class="@if(Route::currentRouteName() == 'unit-kerja.index' || Route::currentRouteName() == 'unit-kerja.create' || Route::currentRouteName() == 'unit-kerja.edit') active @endif">
                    <i class="bi bi-building"></i>
                    <span>Unit Kerja</span>
                </a>
            </li>
            <li>
                <a href="{{ route('mata-pelajaran.index') }}" class="@if(Route::currentRouteName() == 'mata-pelajaran.index' || Route::currentRouteName() == 'mata-pelajaran.create' || Route::currentRouteName() == 'mata-pelajaran.edit') active @endif">
                    <i class="bi bi-book-half"></i>
                    <span>Mata Pelajaran</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="container-fluid">
                <span class="navbar-brand">
                    <i class="bi bi-gear"></i>
                    Sistem Informasi Staff dan Guru
                </span>
                <div class="d-flex align-items-center">
                    <span class="text-muted me-3">
                        <i class="bi bi-calendar3"></i>
                        {{ date('d M Y') }}
                    </span>
                    <img src="https://via.placeholder.com/35" alt="User" class="rounded-circle">
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5 class="alert-heading">
                        <i class="bi bi-exclamation-circle-fill"></i> Terjadi Kesalahan
                    </h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('js')
</body>
</html>
