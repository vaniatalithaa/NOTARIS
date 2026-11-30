@extends('layouts.app')

@section('content')
<section class="module-page archive-page">
    <div class="module-heading module-heading-left">
        <span class="module-kicker">DOKUMEN PPAT</span>
        <h1>Arsip Dokumen</h1>
        <p>Kelola dan temukan dokumen PPAT dengan cepat.</p>
    </div>

    @if(session('success'))
        <div class="flash-success"><i class="fa-solid fa-circle-check"></i>{{ session('success') }}</div>
    @endif

    <div class="archive-toolbar">
        <label class="search-field"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="archiveSearch" placeholder="Cari dokumen atau kategori..."></label>
        <a href="{{ route('ppat.arsip.create') }}" class="primary-action"><i class="fa-solid fa-plus"></i> Tambah Arsip</a>
    </div>

    <div class="data-card table-scroll">
        <table class="clean-table" id="archiveTable">
            <thead><tr><th>Kategori</th><th>Nama Dokumen</th><th>Tanggal</th><th>Ukuran</th><th class="align-right">Aksi</th></tr></thead>
            <tbody>
            @forelse($arsips as $arsip)
                <tr>
                    <td><span class="tag">{{ $arsip->kategori }}</span></td>
                    <td><strong>{{ $arsip->nama_dokumen }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($arsip->tanggal)->locale('id')->translatedFormat('d F Y') }}</td>
                    <td>{{ $arsip->file && \Illuminate\Support\Facades\Storage::disk('public')->exists($arsip->file) ? number_format(\Illuminate\Support\Facades\Storage::disk('public')->size($arsip->file) / 1024, 0) . ' KB' : '-' }}</td>
                    <td class="table-actions"><div class="table-actions-row">
                        @if($arsip->file)<a href="{{ asset('storage/' . $arsip->file) }}" target="_blank" title="Unduh"><i class="fa-solid fa-download"></i></a>@endif
                        <a href="{{ route('ppat.arsip.show', $arsip->id) }}" title="Lihat"><i class="fa-solid fa-eye"></i></a>
                        <form action="{{ route('ppat.arsip.destroy', $arsip->id) }}" method="POST" onsubmit="return confirm('Hapus arsip ini?')">@csrf @method('DELETE')<button type="submit" title="Hapus"><i class="fa-solid fa-trash"></i></button></form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty-state"><i class="fa-solid fa-box-archive"></i>Belum ada arsip dokumen.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

<script>document.getElementById('archiveSearch').addEventListener('input', e => document.querySelectorAll('#archiveTable tbody tr').forEach(row => row.hidden = !row.textContent.toLowerCase().includes(e.target.value.toLowerCase())));</script>
@endsection
