<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Administrasi Notaris</title>


    <!-- =====================================================
         CSS UTAMA
         ===================================================== -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">


    <!-- =====================================================
         CSS DASHBOARD
         ===================================================== -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">


    <!-- =====================================================
         CSS LAPORAN
         ===================================================== -->
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">


    <!-- =====================================================
         CSS PPAT
         ===================================================== -->
    <link rel="stylesheet" href="{{ asset('css/ppat.css') }}">


    <!-- =====================================================
         CSS NOTARIS
         ===================================================== -->
    <link rel="stylesheet" href="{{ asset('css/notaris.css') }}">


    <!-- =====================================================
         CSS DATA KLIEN
         ===================================================== -->
    <link
        rel="stylesheet"
        href="{{ asset('css/dataklien.css') }}?v={{ time() }}"
    >


    <!-- =====================================================
         CSS DISPOSISI
         ===================================================== -->
    <link rel="stylesheet" href="{{ asset('css/disposisi.css') }}">


    <!-- =====================================================
         CSS ARSIP
         ===================================================== -->
    <link rel="stylesheet" href="{{ asset('css/arsip.css') }}">


    <!-- =====================================================
         CSS SURAT MASUK
         ===================================================== -->
    <link
        rel="stylesheet"
        href="{{ asset('css/suratmasuk.css') }}?v={{ time() }}"
    >


    <!-- =====================================================
         CSS SURAT KELUAR
         ===================================================== -->
    <link
        rel="stylesheet"
        href="{{ asset('css/suratkeluar.css') }}"
    >


    <!-- =====================================================
         CSS TAMBAHAN DARI HALAMAN
         ===================================================== -->
    @stack('styles')


    <!-- =====================================================
         FONT AWESOME
         ===================================================== -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

</head>


<body class="app-body">

    <div class="app-shell">
        @include('layouts.partials.admin-sidebar')

        <section class="app-main">
            <header class="app-topbar">
                <button type="button" class="app-sidebar-toggle" aria-label="Buka menu navigasi" aria-expanded="false">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <button type="button" class="app-menu-toggle" aria-label="Pilih dashboard" aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="app-dashboard-menu" hidden>
                    <strong>Pilih Dashboard</strong>
                    <a href="{{ route('dashboard.notaris') }}"><i class="fa-solid fa-scale-balanced"></i> Dashboard Notaris</a>
                    <a href="{{ route('dashboard.ppat') }}"><i class="fa-solid fa-file-signature"></i> Dashboard PPAT</a>
                </div>

                <div class="app-topbar-user">
                    <div class="app-notification">
                        <button type="button" class="app-notification-button" aria-label="Lihat notifikasi" aria-expanded="false">
                            <i class="fa-solid fa-bell"></i>
                            @if($notificationCount > 0)<b>{{ $notificationCount }}</b>@endif
                        </button>
                        <div class="app-notification-panel" hidden>
                            <strong>Notifikasi terbaru</strong>
                            @forelse($notifications as $notification)
                                <a href="{{ $notification['url'] }}" class="notification-item" data-notification-id="{{ $notification['id'] }}"><i class="fa-solid {{ $notification['icon'] }}"></i><span>{{ $notification['text'] }}<small>{{ $notification['time'] }}</small></span></a>
                            @empty
                                <p>Belum ada notifikasi baru.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="app-account">
                        <button type="button" class="app-account-button" aria-expanded="false" aria-label="Menu akun admin">
                            <i class="fa-solid fa-user"></i>
                            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                            <i class="fa-solid fa-chevron-down app-account-chevron"></i>
                        </button>
                        <div class="app-account-menu" hidden>
                            <span class="app-account-email">{{ auth()->user()->email ?? 'admin@kantornotaris.local' }}</span>
                            <a href="{{ route('accounts.index') }}"><i class="fa-solid fa-user-plus"></i> Kelola akun</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="app-page">
                @yield('content')
            </main>
        </section>
    </div>

    <div class="app-overlay" aria-hidden="true"></div>

    {{-- Diletakkan setelah CSS halaman supaya tampilan seluruh modul konsisten. --}}
    <link rel="stylesheet" href="{{ asset('css/admin-shell.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v=2">


    <!-- =====================================================
         JAVASCRIPT TAMBAHAN DARI HALAMAN
         ===================================================== -->
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.querySelector('.app-sidebar');
            const sidebarToggle = document.querySelector('.app-sidebar-toggle');
            const toggle = document.querySelector('.app-menu-toggle');
            const overlay = document.querySelector('.app-overlay');
            const close = () => {
                sidebar.classList.remove('is-open');
                overlay.classList.remove('is-visible');
                sidebarToggle.setAttribute('aria-expanded', 'false');
            };
            overlay.addEventListener('click', close);
            sidebarToggle.addEventListener('click', () => {
                const isOpen = sidebar.classList.toggle('is-open');
                overlay.classList.toggle('is-visible', isOpen);
                sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            });
            sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', close));

            const dashboardMenu = document.querySelector('.app-dashboard-menu');
            toggle.addEventListener('click', () => {
                const isOpen = dashboardMenu.hasAttribute('hidden');
                dashboardMenu.toggleAttribute('hidden', !isOpen);
                toggle.setAttribute('aria-expanded', String(isOpen));
            });

            const notificationButton = document.querySelector('.app-notification-button');
            const notificationPanel = document.querySelector('.app-notification-panel');
            notificationButton.addEventListener('click', () => {
                const isOpen = notificationPanel.hasAttribute('hidden');
                notificationPanel.toggleAttribute('hidden', !isOpen);
                notificationButton.setAttribute('aria-expanded', String(isOpen));
            });

            const accountButton = document.querySelector('.app-account-button');
            const accountMenu = document.querySelector('.app-account-menu');
            accountButton.addEventListener('click', () => {
                const isOpen = accountMenu.hasAttribute('hidden');
                accountMenu.toggleAttribute('hidden', !isOpen);
                accountButton.setAttribute('aria-expanded', String(isOpen));
            });

            // Notifikasi terbaca disimpan di browser admin. Saat sebuah item
            // ditekan, item hilang dan badge langsung berkurang.
            const readKey = 'notaris-read-notifications';
            const readItems = new Set(JSON.parse(localStorage.getItem(readKey) || '[]'));
            const badge = notificationButton.querySelector('b');
            const updateBadge = () => {
                const visible = notificationPanel.querySelectorAll('.notification-item:not([hidden])').length;
                if (!badge) return;
                badge.textContent = visible;
                badge.hidden = visible === 0;
            };
            notificationPanel.querySelectorAll('.notification-item').forEach(item => {
                if (readItems.has(item.dataset.notificationId)) item.hidden = true;
                item.addEventListener('click', () => {
                    readItems.add(item.dataset.notificationId);
                    localStorage.setItem(readKey, JSON.stringify([...readItems]));
                    item.hidden = true;
                    updateBadge();
                });
            });
            updateBadge();
            document.addEventListener('click', event => {
                if (!event.target.closest('.app-notification')) {
                    notificationPanel.setAttribute('hidden', '');
                    notificationButton.setAttribute('aria-expanded', 'false');
                }
                if (!event.target.closest('.app-menu-toggle') && !event.target.closest('.app-dashboard-menu')) {
                    dashboardMenu.setAttribute('hidden', '');
                    toggle.setAttribute('aria-expanded', 'false');
                }
                if (!event.target.closest('.app-account')) {
                    accountMenu.setAttribute('hidden', '');
                    accountButton.setAttribute('aria-expanded', 'false');
                }
            });
        });
    </script>

</body>

</html>
