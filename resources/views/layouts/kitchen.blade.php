<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('favicon.png') }}?v=20261130d">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=20261130d">

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'Quattro Coffee - Kitchen')
    </title>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/kitchen.css') }}?v=20261125-nav-unified"
    >

    @stack('styles')
</head>

<body>

<div class="kitchen-app">

    <div class="kitchen-shell">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">

                <div class="brand-icon">
                    <i class="fa-solid fa-mug-hot"></i>
                </div>

                <div>

                    <strong>QUATTRO</strong>

                    <span>KITCHEN</span>

                </div>

            </div>


            <nav>

                <!-- DASHBOARD -->
                <a
                    href="{{ route('kitchen.dashboard') }}"
                    class="side-link {{ request()->routeIs('kitchen.dashboard') ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-chart-pie"></i>

                    <span>
                        Dashboard
                    </span>

                </a>


                <!-- PESANAN -->
                <a
                    href="{{ route('kitchen.incoming') }}"
                    class="side-link {{ request()->routeIs('kitchen.incoming') ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-bell"></i>

                    <span>
                        Pesanan
                    </span>

                    <b id="new-count">
                        {{ \App\Models\Order::where('payment_status', 'Dibayar')
                            ->where('status', 'Menunggu')
                            ->count() }}
                    </b>

                </a>


                <!-- SELESAI -->
                <a
                    href="{{ route('kitchen.completed') }}"
                    class="side-link {{ request()->routeIs('kitchen.completed') ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-circle-check"></i>

                    <span>
                        Selesai
                    </span>

                    <b id="ready-count">
                        {{ \App\Models\Order::where('payment_status', 'Dibayar')
                            ->where('status', 'Selesai')
                            ->count() }}
                    </b>

                </a>


                <!-- RIWAYAT -->
                <a
                    href="{{ route('kitchen.history') }}"
                    class="side-link {{ request()->routeIs('kitchen.history') ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-clock-rotate-left"></i>

                    <span>
                        Riwayat
                    </span>

                </a>

                <a href="{{ route('kitchen.leave') }}" class="side-link {{ request()->routeIs('kitchen.leave*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-plus"></i><span>Pengajuan Cuti</span>
                </a>

            </nav>


            <!-- USER -->
            <div class="kitchen-user">

                <div class="avatar">
                    K
                </div>

                <div>

                    <strong>{{ auth()->user()->username ?? auth()->user()->name }}</strong>

                    <small>
                        {{ auth()->user()->employee?->shift ?? 'Shift belum diatur' }} · Kitchen
                    </small>

                </div>

            </div>


            <!-- LOGOUT -->
            <form
                action="{{ route('admin.logout') }}"
                method="POST"
                class="logout-form"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-btn"
                >

                    <i class="fa-solid fa-right-from-bracket"></i>

                    <span>
                        Logout
                    </span>

                </button>

            </form>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="main-content">

            @if(session('error'))
                <div class="kitchen-alert" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')

        </main>

    </div>

</div>


<!-- KITCHEN JAVASCRIPT -->
<script src="{{ asset('js/kitchen.js') }}?v=20261125-global-motion"></script>

@stack('scripts')

<script src="{{ asset('js/notifications.js') }}?v=20261130-auto-dismiss-4s"></script>
    @vite('resources/js/app.js')
</body>

</html>



