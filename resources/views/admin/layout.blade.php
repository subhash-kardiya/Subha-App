<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - SubhaApp')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            background: #f5f7fa;
            min-height: 100vh
        }

        ::-webkit-scrollbar {
            width: 5px;
            height: 5px
        }

        ::-webkit-scrollbar-track {
            background: transparent
        }

        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px
        }

        /* SIDEBAR 240px */
        .sb {
            width: 240px;
            min-width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0f172a;
            z-index: 50;
            display: flex;
            flex-direction: column;
            transition: all .3s ease;
            overflow: hidden
        }

        .sb.collapsed {
            width: 68px;
            min-width: 68px
        }

        .sb.collapsed .sb-text {
            display: none
        }

        .sb.collapsed .sb-section {
            display: none
        }

        .sb.collapsed .sb-logo-text {
            display: none
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            margin: 1px 10px;
            border-radius: 10px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all .2s
        }

        .sb-link:hover {
            background: rgba(255, 255, 255, .06);
            color: #e2e8f0
        }

        .sb-link.active {
            background: linear-gradient(135deg, rgba(99, 102, 241, .2), rgba(139, 92, 246, .15));
            color: #a5b4fc
        }

        .sb-link.active i {
            color: #a5b4fc
        }

        .sb-section {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: #475569;
            font-weight: 600;
            padding: 20px 16px 6px;
            cursor: default
        }

        /* MAIN */
        .mc {
            margin-left: 240px;
            transition: margin-left .3s ease;
            min-height: 100vh
        }

        .mc.shifted {
            margin-left: 68px
        }

        /* GLASS NAV */
        .gn {
            height: 64px;
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px
        }

        /* CONTAINER max 1200px */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px
        }

        /* CARD */
        .card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #f0f1f3;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            transition: all .25s ease
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, .06)
        }

        /* STAT CARD */
        .stat {
            transition: all .25s ease
        }

        .stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .07)
        }

        /* TABLE */
        table.dt {
            width: 100%;
            border-collapse: collapse
        }

        table.dt thead th {
            background: #f8fafc;
            padding: 13px 16px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #64748b;
            font-weight: 600;
            text-align: left;
            border-bottom: 2px solid #e5e7eb
        }

        table.dt tbody td {
            padding: 13px 16px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9
        }

        table.dt tbody tr {
            transition: background .15s
        }

        table.dt tbody tr:hover {
            background: #f8faff
        }

        /* DATATABLE PAGINATION */
        .dt-wrap .dataTables_filter {
            margin-bottom: 14px
        }

        .dt-wrap .dataTables_filter label {
            font-size: 13px;
            color: #64748b
        }

        .dt-wrap .dataTables_filter input {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            padding: 8px 14px !important;
            font-size: 13px !important;
            margin-left: 8px !important;
            width: 220px !important;
            outline: none !important
        }

        .dt-wrap .dataTables_filter input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .08) !important
        }

        .dt-wrap .dataTables_length {
            margin-bottom: 14px
        }

        .dt-wrap .dataTables_length label {
            font-size: 13px;
            color: #64748b
        }

        .dt-wrap .dataTables_length select {
            border: 1px solid #e5e7eb !important;
            border-radius: 8px !important;
            padding: 5px 8px !important;
            font-size: 13px !important;
            outline: none !important;
            margin: 0 6px !important
        }

        .dt-wrap .dataTables_info {
            font-size: 13px;
            color: #94a3b8;
            padding: 14px 0 !important
        }

        .dt-wrap .dataTables_paginate {
            padding: 14px 0 !important;
            display: flex;
            align-items: center;
            gap: 4px;
            justify-content: flex-end
        }

        .dt-wrap .paginate_button {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px !important;
            border-radius: 10px !important;
            border: 1px solid #e5e7eb !important;
            background: #fff !important;
            color: #475569 !important;
            font-size: 13px !important;
            font-weight: 500;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none !important
        }

        .dt-wrap .paginate_button:hover {
            background: #eef2ff !important;
            color: #6366f1 !important;
            border-color: #c7d2fe !important
        }

        .dt-wrap .paginate_button.current {
            background: #6366f1 !important;
            color: #fff !important;
            border-color: #6366f1 !important;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .25)
        }

        .dt-wrap .paginate_button.disabled {
            opacity: .35;
            cursor: not-allowed
        }

        .dt-wrap .paginate_button.disabled:hover {
            background: #fff !important;
            color: #475569 !important;
            border-color: #e5e7eb !important
        }

        .dt-wrap .dataTables_paginate .ellipsis {
            min-width: auto;
            padding: 0 2px !important;
            border: none !important;
            background: transparent !important;
            color: #94a3b8 !important
        }

        /* BADGE */
        .bdg {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600
        }

        .bdg::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%
        }

        .bdg-pending {
            background: #fef3c7;
            color: #92400e
        }

        .bdg-pending::before {
            background: #f59e0b
        }

        .bdg-processing {
            background: #dbeafe;
            color: #1e40af
        }

        .bdg-processing::before {
            background: #3b82f6
        }

        .bdg-shipped {
            background: #ede9fe;
            color: #5b21b6
        }

        .bdg-shipped::before {
            background: #8b5cf6
        }

        .bdg-delivered {
            background: #d1fae5;
            color: #065f46
        }

        .bdg-delivered::before {
            background: #10b981
        }

        .bdg-cancelled {
            background: #fee2e2;
            color: #991b1b
        }

        .bdg-cancelled::before {
            background: #ef4444
        }

        .bdg-paid {
            background: #d1fae5;
            color: #065f46
        }

        .bdg-paid::before {
            background: #10b981
        }

        .bdg-failed {
            background: #fee2e2;
            color: #991b1b
        }

        .bdg-failed::before {
            background: #ef4444
        }

        /* ACTION BTNS */
        .abtn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
            border: none;
            cursor: pointer
        }

        .abtn:hover {
            transform: scale(1.08)
        }

        .abtn-v {
            background: #eef2ff;
            color: #6366f1
        }

        .abtn-v:hover {
            background: #6366f1;
            color: #fff
        }

        .abtn-g {
            background: #ecfdf5;
            color: #059669
        }

        .abtn-g:hover {
            background: #059669;
            color: #fff
        }

        .abtn-r {
            background: #fef2f2;
            color: #dc2626
        }

        .abtn-r:hover {
            background: #dc2626;
            color: #fff
        }

        /* TOOLTIP */
        .tip {
            position: relative
        }

        .tip::after {
            content: attr(data-t);
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%) scale(.85);
            background: #1e293b;
            color: #fff;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: all .2s;
            z-index: 10
        }

        .tip:hover::after {
            opacity: 1;
            transform: translateX(-50%) scale(1)
        }

        /* SLIDE PANEL */
        .sp {
            position: fixed;
            top: 0;
            right: -480px;
            width: 480px;
            height: 100vh;
            background: #fff;
            z-index: 100;
            box-shadow: -8px 0 40px rgba(0, 0, 0, .12);
            transition: right .35s cubic-bezier(.4, 0, .2, 1);
            overflow-y: auto
        }

        .sp.open {
            right: 0
        }

        .spo {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .35);
            z-index: 99;
            opacity: 0;
            pointer-events: none;
            transition: opacity .3s;
            backdrop-filter: blur(3px)
        }

        .spo.open {
            opacity: 1;
            pointer-events: auto
        }

        /* TOAST */
        .tst {
            animation: tin .35s ease forwards
        }

        @keyframes tin {
            from {
                transform: translateX(120%);
                opacity: 0
            }

            to {
                transform: translateX(0);
                opacity: 1
            }
        }

        .tst-out {
            animation: tout .3s ease-in forwards
        }

        @keyframes tout {
            to {
                transform: translateX(120%);
                opacity: 0
            }
        }

        /* GRADIENT BTN */
        .gbtn {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 13.5px;
            transition: all .25s;
            box-shadow: 0 3px 12px rgba(99, 102, 241, .25);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none
        }

        .gbtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, .35)
        }

        /* NOTIF */
        .nbadge {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 16px;
            height: 16px;
            background: #ef4444;
            color: #fff;
            border-radius: 50%;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            border: 2px solid #fff
        }

        /* COUNT */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .5
            }
        }

        .pulse {
            animation: pulse 2s infinite
        }

        /* FORM */
        .fi {
            transition: all .2s;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13.5px;
            outline: none;
            width: 100%
        }

        .fi:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .08)
        }

        /* MOBILE */
        @media(max-width:768px) {
            .sb {
                left: -240px
            }

            .sb.mob {
                left: 0
            }

            .mc {
                margin-left: 0 !important
            }

            .sp {
                width: 100%;
                right: -100%
            }

            .container {
                padding: 16px
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <div id="mobOvl" style="position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:45;display:none"
        onclick="closeMob()"></div>

    <!-- SIDEBAR -->
    <aside id="sb" class="sb">
        <div style="padding:18px 16px;display:flex;align-items:center;gap:10px;border-bottom:1px solid #1e293b">
            <div
                style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas fa-store" style="color:#fff;font-size:14px"></i>
            </div>
            <div class="sb-logo-text">
                <div style="color:#fff;font-weight:700;font-size:15px">SubhaApp</div>
                <div style="color:#64748b;font-size:10px">Admin Panel</div>
            </div>

        </div>
        <nav style="flex:1;padding:8px 0;overflow-y:auto">
            <div class="sb-section">Main</div>
            <a href="{{ route('admin.dashboard') }}"
                class="sb-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large" style="width:20px;text-align:center;font-size:14px"></i><span
                    class="sb-text">Dashboard</span>
            </a>
            <div class="sb-section">Store</div>
            <a href="{{ route('admin.products.index') }}"
                class="sb-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-box" style="width:20px;text-align:center;font-size:14px"></i><span
                    class="sb-text">Products</span>
            </a>
            <a href="{{ route('admin.categories.index') }}"
                class="sb-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-layer-group" style="width:20px;text-align:center;font-size:14px"></i><span
                    class="sb-text">Categories</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
                class="sb-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag" style="width:20px;text-align:center;font-size:14px"></i><span
                    class="sb-text">Orders</span>
            </a>
            <div class="sb-section">Other</div>
            <a href="#" class="sb-link"><i class="fas fa-users"
                    style="width:20px;text-align:center;font-size:14px"></i><span class="sb-text">Customers</span></a>
            <a href="#" class="sb-link"><i class="fas fa-chart-bar"
                    style="width:20px;text-align:center;font-size:14px"></i><span class="sb-text">Analytics</span></a>
            <a href="#" class="sb-link"><i class="fas fa-cog"
                    style="width:20px;text-align:center;font-size:14px"></i><span class="sb-text">Settings</span></a>
        </nav>
        <div style="padding:10px;border-top:1px solid #1e293b">
            <a href="{{ url('/') }}" class="sb-link"><i class="fas fa-external-link-alt"
                    style="width:20px;text-align:center;font-size:14px"></i><span class="sb-text">View Store</span></a>
            <form action="{{ route('logout') }}" method="POST" style="margin:0">@csrf
                <button type="submit" class="sb-link"
                    style="width:100%;text-align:left;background:none;border:none;cursor:pointer">
                    <i class="fas fa-sign-out-alt" style="width:20px;text-align:center;font-size:14px"></i><span
                        class="sb-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div id="mc" class="mc">
        <!-- TOP NAVBAR -->
        <header class="gn">
            <div style="display:flex;align-items:center;gap:12px">
                <button onclick="mobSb()"
                    style="width:38px;height:38px;border-radius:10px;border:none;background:transparent;cursor:pointer;display:none"
                    class="mob-btn">
                    <i class="fas fa-bars" style="color:#64748b"></i>
                </button>
                <button onclick="togSb()"
                    style="width:38px;height:38px;border-radius:10px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center"
                    class="hidden md:flex">
                    <i class="fas fa-bars" style="color:#94a3b8;font-size:14px"></i>
                </button>
                <h1 style="font-size:16px;font-weight:700;color:#0f172a" class="hidden sm:block">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div style="flex:1;max-width:380px;margin:0 20px" class="hidden sm:block">
                <div style="position:relative">
                    <input type="text" placeholder="Search..."
                        style="width:100%;padding:9px 14px 9px 38px;background:#f1f5f9;border:1px solid transparent;border-radius:50px;font-size:13px;outline:none;transition:all .2s">
                    <i class="fas fa-search"
                        style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:12px"></i>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:10px">
                <div style="position:relative">
                    <button onclick="togNotif()"
                        style="width:38px;height:38px;border-radius:10px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;position:relative">
                        <i class="fas fa-bell" style="color:#64748b;font-size:15px"></i>
                        <span class="nbadge">3</span>
                    </button>
                    <div id="notif"
                        style="display:none;position:absolute;right:0;top:48px;width:300px;background:#fff;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.12);border:1px solid #e5e7eb;overflow:hidden;z-index:50">
                        <div
                            style="padding:14px 16px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
                            <span style="font-weight:700;color:#0f172a;font-size:14px">Notifications</span>
                            <span
                                style="font-size:10px;background:#eef2ff;color:#6366f1;padding:2px 8px;border-radius:20px;font-weight:600">3
                                new</span>
                        </div>
                        <div style="max-height:260px;overflow-y:auto">
                            <div
                                style="padding:12px 16px;border-bottom:1px solid #f8fafc;display:flex;gap:10px;cursor:pointer">
                                <div
                                    style="width:36px;height:36px;background:#ecfdf5;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas fa-shopping-bag" style="color:#10b981;font-size:12px"></i>
                                </div>
                                <div>
                                    <p style="font-size:12.5px;font-weight:600;color:#1e293b">New order received</p>
                                    <p style="font-size:10px;color:#94a3b8">2 min ago</p>
                                </div>
                            </div>
                            <div
                                style="padding:12px 16px;border-bottom:1px solid #f8fafc;display:flex;gap:10px;cursor:pointer">
                                <div
                                    style="width:36px;height:36px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas fa-user" style="color:#3b82f6;font-size:12px"></i>
                                </div>
                                <div>
                                    <p style="font-size:12.5px;font-weight:600;color:#1e293b">New user registered</p>
                                    <p style="font-size:10px;color:#94a3b8">15 min ago</p>
                                </div>
                            </div>
                            <div style="padding:12px 16px;display:flex;gap:10px;cursor:pointer">
                                <div
                                    style="width:36px;height:36px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas fa-star" style="color:#f59e0b;font-size:12px"></i>
                                </div>
                                <div>
                                    <p style="font-size:12.5px;font-weight:600;color:#1e293b">New product review</p>
                                    <p style="font-size:10px;color:#94a3b8">1 hr ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;padding-left:10px;border-left:1px solid #e5e7eb">
                    <div style="text-align:right" class="hidden sm:block">
                        <p style="font-size:12.5px;font-weight:600;color:#0f172a">{{ auth()->user()->name }}</p>
                        <p style="font-size:10px;color:#94a3b8">Admin</p>
                    </div>
                    <div
                        style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;box-shadow:0 2px 8px rgba(99,102,241,.3)">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="container">
            <!-- TOAST -->
            <div id="toastBox"
                style="position:fixed;top:80px;right:24px;z-index:200;display:flex;flex-direction:column;gap:10px;max-width:360px">
                @if (session('success'))
                    <div class="tst"
                        style="background:#fff;border-left:4px solid #10b981;padding:14px 18px;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.1);display:flex;align-items:center;gap:10px">
                        <div
                            style="width:32px;height:32px;background:#ecfdf5;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="fas fa-check" style="color:#10b981;font-size:12px"></i>
                        </div>
                        <span style="font-weight:600;font-size:12.5px;color:#1e293b">{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()"
                            style="margin-left:auto;background:none;border:none;color:#94a3b8;cursor:pointer"><i
                                class="fas fa-times"></i></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="tst"
                        style="background:#fff;border-left:4px solid #ef4444;padding:14px 18px;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.1);display:flex;align-items:center;gap:10px">
                        <div
                            style="width:32px;height:32px;background:#fef2f2;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="fas fa-exclamation" style="color:#ef4444;font-size:12px"></i>
                        </div>
                        <span style="font-weight:600;font-size:12.5px;color:#1e293b">{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()"
                            style="margin-left:auto;background:none;border:none;color:#94a3b8;cursor:pointer"><i
                                class="fas fa-times"></i></button>
                    </div>
                @endif
            </div>

            @yield('content')
        </div>
    </div>

    <!-- SLIDE PANEL -->
    <div id="spo" class="spo" onclick="closeSp()"></div>
    <div id="sp" class="sp">
        <div id="spc"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                search: '',
                searchPlaceholder: 'Search...',
                lengthMenu: 'Show _MENU_',
                info: 'Showing _START_-_END_ of _TOTAL_',
                infoEmpty: 'No data',
                emptyTable: 'No data available',
                paginate: {
                    first: '&laquo;',
                    last: '&raquo;',
                    next: '&rsaquo;',
                    previous: '&lsaquo;'
                }
            },
            dom: '<"flex justify-between items-center mb-3"lf>rtip'
        });

        function togSb() {
            var s = document.getElementById('sb'),
                m = document.getElementById('mc'),
                i = document.getElementById('sbIco');
            s.classList.toggle('collapsed');
            m.classList.toggle('shifted');
            if (i) i.style.transform = s.classList.contains('collapsed') ? 'rotate(180deg)' : ''
        }

        function mobSb() {
            document.getElementById('sb').classList.toggle('mob');
            document.getElementById('mobOvl').style.display = 'block'
        }

        function closeMob() {
            document.getElementById('sb').classList.remove('mob');
            document.getElementById('mobOvl').style.display = 'none'
        }

        function togNotif() {
            document.getElementById('notif').style.display = document.getElementById('notif').style.display === 'none' ?
                'block' : 'none'
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('[onclick="togNotif()"]') && !e.target.closest('#notif')) document.getElementById(
                'notif').style.display = 'none'
        });

        function openSp(c) {
            document.getElementById('spc').innerHTML = c;
            document.getElementById('sp').classList.add('open');
            document.getElementById('spo').classList.add('open');
            document.body.style.overflow = 'hidden'
        }

        function closeSp() {
            document.getElementById('sp').classList.remove('open');
            document.getElementById('spo').classList.remove('open');
            document.body.style.overflow = ''
        }

        function toast(msg, type) {
            var b = document.getElementById('toastBox'),
                bc = type === 'success' ? '#10b981' : '#ef4444',
                ic = type === 'success' ? '#ecfdf5' : '#fef2f2',
                ix = type === 'success' ? 'fa-check' : 'fa-exclamation',
                t = document.createElement('div');
            t.className = 'tst';
            t.style.cssText = 'background:#fff;border-left:4px solid ' + bc +
                ';padding:14px 18px;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.1);display:flex;align-items:center;gap:10px';
            t.innerHTML = '<div style="width:32px;height:32px;background:' + ic +
                ';border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas ' +
                ix + '" style="color:' + bc +
                ';font-size:12px"></i></div><span style="font-weight:600;font-size:12.5px;color:#1e293b">' + msg +
                '</span><button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;color:#94a3b8;cursor:pointer"><i class="fas fa-times"></i></button>';
            b.appendChild(t);
            setTimeout(function() {
                t.classList.add('tst-out');
                setTimeout(function() {
                    t.remove()
                }, 300)
            }, 3000)
        }

        function imgFallback(el) {
            if (!el || el.dataset.fa) return;
            var f = el.dataset.fb;
            if (!f) return;
            el.dataset.fa = 1;
            el.src = f
        }

        function countUp(el, tgt) {
            var d = 1200,
                st = null;

            function step(ts) {
                if (!st) st = ts;
                var p = Math.min((ts - st) / d, 1),
                    e = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(e * tgt).toLocaleString('en-IN');
                if (p < 1) requestAnimationFrame(step);
                else el.textContent = parseFloat(tgt).toLocaleString('en-IN', {
                    minimumFractionDigits: String(tgt).includes('.') ? 2 : 0,
                    maximumFractionDigits: String(tgt).includes('.') ? 2 : 0
                })
            }
            requestAnimationFrame(step)
        }

        // mobile responsive for sidebar btn
        if (window.innerWidth <= 768) {
            document.querySelector('.mob-btn').style.display = 'flex'
        }
    </script>
    @stack('scripts')
</body>

</html>
