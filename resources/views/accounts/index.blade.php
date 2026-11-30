@extends('layouts.app')

@section('content')
<section class="module-page accounts-page">
    <div class="module-heading"><span class="module-kicker">AKUN ADMIN</span><h1>Kelola Akun</h1><p>Tambahkan email lain yang dapat mengakses sistem administrasi.</p></div>
    @if(session('success'))<div class="account-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>@endif
    <div class="accounts-grid">
        <section class="form-card"><h2>Tambah Akun Baru</h2><form action="{{ route('accounts.store') }}" method="POST">@csrf<label>Nama<input type="text" name="name" value="{{ old('name') }}" placeholder="Nama pengguna" required></label>@error('name')<small class="account-error">{{ $message }}</small>@enderror<label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required></label>@error('email')<small class="account-error">{{ $message }}</small>@enderror<label>Password<span class="password-field"><input type="password" name="password" placeholder="Minimal 8 karakter" required><button type="button" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false"><i class="fa-solid fa-eye"></i></button></span></label>@error('password')<small class="account-error">{{ $message }}</small>@enderror<label>Konfirmasi password<span class="password-field"><input type="password" name="password_confirmation" placeholder="Ulangi password" required><button type="button" class="password-toggle" aria-label="Tampilkan konfirmasi password" aria-pressed="false"><i class="fa-solid fa-eye"></i></button></span></label><button type="submit" class="primary-action"><i class="fa-solid fa-user-plus"></i> Tambah Akun</button></form></section>
        <section class="data-card accounts-list"><h2>Email yang Terdaftar</h2><p>Akun berikut dapat digunakan pada halaman login.</p><div class="account-list">@foreach($users as $user)<div><span class="account-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span><span><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></span>@if(auth()->id() === $user->id)<em>Akun aktif</em>@endif</div>@endforeach</div></section>
    </div>
</section>
@push('scripts')
<script>
document.querySelectorAll('.password-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const input = button.previousElementSibling;
        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        button.setAttribute('aria-pressed', String(!isVisible));
        button.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
        button.querySelector('i').className = `fa-solid ${isVisible ? 'fa-eye' : 'fa-eye-slash'}`;
    });
});
</script>
@endpush
@endsection
