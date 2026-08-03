<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') || {{ config('app.name') }}</title>
    <meta content="" name="author">
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.png') }}">

    @include('includes.main-css')

    {{-- ===== PREMIUM WHITE & FOREST GREEN THEME ===== --}}
    <style>
        /* ── Base ── */
        body {
            background: #f4f7f4 !important;  /* soft off‑white with a hint of green */
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        /* ── Sidebar ── */
        .c-sidebar {
            background: #ffffff !important;
            border-right: 1px solid #e2ece2 !important;
            box-shadow: 4px 0 20px rgba(27, 77, 62, 0.04);
        }
        .c-sidebar-brand {
            background: #ffffff !important;
            border-bottom: 1px solid #e2ece2 !important;
        }
        .c-sidebar-nav .c-sidebar-nav-link {
            color: #3d4f4a !important;
            font-weight: 500;
            border-left: 3px solid transparent;
            padding: 0.7rem 1.2rem;
            transition: all 0.2s ease;
        }
        .c-sidebar-nav .c-sidebar-nav-link:hover {
            background: #eef6ee !important;
            color: #1B4D3E !important;
            border-left-color: #2E7D32;
        }
        .c-sidebar-nav .c-sidebar-nav-link.c-active {
            background: #e8f1e8 !important;
            color: #1B4D3E !important;
            border-left-color: #2E7D32;
            font-weight: 600;
        }
        .c-sidebar-nav .c-sidebar-nav-icon {
            color: #5a7a6a !important;
        }
        .c-sidebar-nav .c-sidebar-nav-link:hover .c-sidebar-nav-icon,
        .c-sidebar-nav .c-sidebar-nav-link.c-active .c-sidebar-nav-icon {
            color: #1B4D3E !important;
        }
        /* Dropdown items */
        .c-sidebar-nav .c-sidebar-nav-dropdown-items {
            background: #ffffff !important;
            border-left: 1px solid #e2ece2;
        }
        .c-sidebar-nav .c-sidebar-nav-dropdown-items .c-sidebar-nav-link {
            padding-left: 2.5rem !important;
        }
        .c-sidebar-nav .c-sidebar-nav-dropdown.c-show > .c-sidebar-nav-dropdown-toggle {
            background: #eef6ee !important;
            color: #1B4D3E !important;
        }
        /* scrollbar */
        .c-sidebar .ps__thumb-y {
            background: #b8d0b8 !important;
        }

        /* ── Header ── */
        .c-header {
            background: #ffffff !important;
            border-bottom: 1px solid #e2ece2 !important;
            box-shadow: 0 2px 12px rgba(27, 77, 62, 0.03);
        }
        .c-header .nav-link {
            color: #3d4f4a !important;
        }
        .c-header .nav-link:hover {
            color: #1B4D3E !important;
        }

        /* ── Subheader / Breadcrumb ── */
        .c-subheader {
            background: #fafcfa !important;
            border-bottom: 1px solid #e2ece2 !important;
        }
        .breadcrumb-item {
            color: #5a7a6a !important;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #1B4D3E !important;
            font-weight: 600;
        }
        .breadcrumb-item a {
            color: #2E7D32 !important;
            text-decoration: none;
        }
        .breadcrumb-item a:hover {
            color: #1B4D3E !important;
            text-decoration: underline;
        }

        /* ── Main content area ── */
        .c-body {
            background: #f4f7f4 !important;
        }
        .c-main {
            background: transparent !important;
        }

        /* ── Footer ── */
        .c-footer {
            background: #ffffff !important;
            color: #3d4f4a !important;
            border-top: 1px solid #e2ece2 !important;
            box-shadow: 0 -2px 12px rgba(27, 77, 62, 0.02);
        }
        .c-footer a {
            color: #2E7D32 !important;
        }
        .c-footer a:hover {
            color: #1B4D3E !important;
        }

        /* ── Cards & panels (global) ── */
        .card {
            border: none !important;
            border-radius: 16px !important;
            box-shadow: 0 4px 16px rgba(27, 77, 62, 0.04) !important;
            background: #ffffff !important;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            box-shadow: 0 8px 30px rgba(27, 77, 62, 0.08) !important;
        }
        .card-header {
            background: transparent !important;
            border-bottom: 1px solid #e2ece2 !important;
            font-weight: 600;
            color: #1B4D3E;
        }

        /* ── Buttons ── */
        .btn-primary {
            background: #2E7D32 !important;
            border-color: #2E7D32 !important;
            color: #fff !important;
        }
        .btn-primary:hover {
            background: #1B4D3E !important;
            border-color: #1B4D3E !important;
        }
        .btn-outline-primary {
            color: #2E7D32 !important;
            border-color: #2E7D32 !important;
        }
        .btn-outline-primary:hover {
            background: #2E7D32 !important;
            color: #fff !important;
        }

        /* ── Custom scroll ── */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #eef6ee;
        }
        ::-webkit-scrollbar-thumb {
            background: #a5c0a5;
            border-radius: 8px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #7fa37f;
        }

        /* ── Utility accents ── */
        .text-forest {
            color: #1B4D3E !important;
        }
        .bg-forest-soft {
            background: #eef6ee !important;
        }
        .border-forest {
            border-color: #2E7D32 !important;
        }

        /* ── Optional: minimal leaf pattern on body ── */
        .c-app {
            background-image: radial-gradient(circle at 20% 50%, rgba(46, 125, 50, 0.02) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(27, 77, 62, 0.02) 0%, transparent 50%);
        }
    </style>
</head>

<body class="c-app">
    @include('layouts.sidebar')

    <div class="c-wrapper">
        <header class="c-header c-header-light c-header-fixed">
            @include('layouts.header')
            <div class="c-subheader justify-content-between px-3">
                @yield('breadcrumb')
            </div>
        </header>

        <div class="c-body">
            <main class="c-main">
                @yield('content')
            </main>
        </div>

        @include('layouts.footer')
    </div>

    @include('includes.main-js')
</body>
</html>
