@extends('layouts.app')

@section('content')
<section class="dashboard-page">
    <div class="dashboard-intro"><span class="module-kicker">KANTOR NOTARIS</span><h1>Dashboard Notaris</h1><p>Ringkasan aktivitas administrasi Kantor Notaris.</p></div>
    <div class="dashboard-stats">
        @foreach($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="dashboard-stat"><span class="dashboard-stat-icon"><i class="fa-solid {{ $stat['icon'] }}"></i></span><strong data-stat-value="{{ $stat['key'] }}">{{ $stat['value'] }}</strong><small>{{ $stat['label'] }}</small></a>
        @endforeach
    </div>
    <div class="dashboard-panels">
        <section class="dashboard-panel"><header><h2>Aktivitas Notaris</h2><p>Ringkasan data yang tercatat di sistem.</p></header><div class="chart-bars" data-chart-bars>@foreach($chart as $day)<span title="{{ $day['label'] }}: {{ $day['value'] }} data" style="height: {{ $day['value'] ? max(18, min(100, $day['value'] * 22)) : 8 }}%"></span>@endforeach</div><p class="chart-caption">Aktivitas tujuh hari terakhir</p></section>
        <section class="dashboard-panel"><header><h2>Aktivitas Terbaru</h2><p>Data Notaris yang paling baru ditambahkan.</p></header><div class="dashboard-activity-list" data-activity-list>@forelse($activities as $activity)<a href="{{ route($activity['route']) }}"><i class="fa-solid {{ $activity['icon'] }}"></i><span><strong>{{ $activity['title'] }}</strong><small>{{ $activity['detail'] }} &middot; {{ $activity['time'] }}</small></span></a>@empty<p class="no-activity">Belum ada aktivitas. Tambahkan data untuk mulai melihat ringkasan.</p>@endforelse</div></section>
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const endpoint = '{{ route('dashboard.notaris.data') }}';
    const updateDashboard = async () => {
        if (document.hidden) return;
        try {
            const response = await fetch(endpoint, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!response.ok) return;
            const data = await response.json();
            data.stats.forEach(stat => {
                const value = document.querySelector(`[data-stat-value="${stat.key}"]`);
                if (value) value.textContent = stat.value;
            });
            const bars = document.querySelector('[data-chart-bars]');
            if (bars) bars.replaceChildren(...data.chart.map(day => {
                const bar = document.createElement('span');
                bar.style.height = `${day.value ? Math.max(18, Math.min(100, day.value * 22)) : 8}%`;
                bar.title = `${day.label}: ${day.value} data`;
                return bar;
            }));
            const list = document.querySelector('[data-activity-list]');
            if (!list) return;
            list.replaceChildren();
            if (!data.activities.length) {
                const empty = document.createElement('p'); empty.className = 'no-activity'; empty.textContent = 'Belum ada aktivitas. Tambahkan data untuk mulai melihat ringkasan.'; list.append(empty); return;
            }
            data.activities.forEach(activity => {
                const link = document.createElement('a'); link.href = activity.url;
                const icon = document.createElement('i'); icon.className = `fa-solid ${activity.icon}`;
                const text = document.createElement('span');
                const title = document.createElement('strong'); title.textContent = activity.title;
                const detail = document.createElement('small'); detail.textContent = `${activity.detail} · ${activity.time}`;
                text.append(title, detail); link.append(icon, text); list.append(link);
            });
        } catch (_) {}
    };
    setInterval(updateDashboard, 5000);
    document.addEventListener('visibilitychange', updateDashboard);
})();
</script>
@endpush
