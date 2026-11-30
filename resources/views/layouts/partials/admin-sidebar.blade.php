@php
    $isPpat = request()->is('ppat*') || request()->is('dashboard/ppat*');
    $dashboard = $isPpat ? 'dashboard.ppat' : 'dashboard.notaris';
    $suratMasuk = $isPpat ? 'ppat.suratmasuk.index' : 'suratmasuk.index';
    $suratKeluar = $isPpat ? 'ppat.suratkeluar.index' : 'suratkeluar.index';
    $klien = $isPpat ? 'ppat.klien.index' : 'klien.index';
    $arsip = $isPpat ? 'ppat.arsip.index' : 'arsip';
    $laporan = $isPpat ? 'ppat.laporan.index' : 'laporan';
    $prefix = $isPpat ? 'ppat' : '';
@endphp

<aside class="app-sidebar">
    <div class="app-brand">
        <div class="app-brand-icon"><i class="fa-solid {{ $isPpat ? 'fa-file-signature' : 'fa-scale-balanced' }}"></i></div>
        <h1>KANTOR<br>{{ $isPpat ? 'PPAT' : 'NOTARIS' }}</h1>
        <p>YATUN NURYATI,<br>S.H., M.Kn.</p>
    </div>

    <nav class="app-nav" aria-label="Navigasi utama">
        <a href="{{ route($dashboard) }}" class="{{ request()->routeIs($dashboard) ? 'active' : '' }}"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
        <a href="{{ route($suratMasuk) }}" class="{{ request()->routeIs($prefix ? 'ppat.suratmasuk.*' : 'suratmasuk.*') ? 'active' : '' }}"><i class="fa-solid fa-inbox"></i><span>Surat Masuk</span></a>
        <a href="{{ route($suratKeluar) }}" class="{{ request()->routeIs($prefix ? 'ppat.suratkeluar.*' : 'suratkeluar.*') ? 'active' : '' }}"><i class="fa-solid fa-file-export"></i><span>Surat Keluar</span></a>
        <a href="{{ route($klien) }}" class="{{ request()->routeIs($prefix ? 'ppat.klien.*' : 'klien.*') ? 'active' : '' }}"><i class="fa-solid fa-users"></i><span>Data Klien</span></a>
        <a href="{{ route($arsip) }}" class="{{ request()->routeIs($prefix ? 'ppat.arsip.*' : 'arsip*') ? 'active' : '' }}"><i class="fa-solid fa-box-archive"></i><span>Arsip Dokumen</span></a>
        <a href="{{ route($laporan) }}" class="{{ request()->routeIs($prefix ? 'ppat.laporan.*' : 'laporan*') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i><span>Laporan</span></a>
    </nav>

    <a href="{{ route($isPpat ? 'dashboard.notaris' : 'dashboard.ppat') }}" class="app-role-switch">
        <i class="fa-solid fa-right-left"></i>
        <span>Pindah ke {{ $isPpat ? 'Notaris' : 'PPAT' }}</span>
    </a>
</aside>
