@extends('layouts.app')

@section('title', 'Daftar')

@push('styles')
    <link href="{{ asset('css/laundry.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-side">
        <div class="brand-big"><i class="bi bi-droplet-fill"></i> Program Laundry</div>
        <h1>Mulai pesan<br>laundry online.</h1>
        <p>Buat akun gratis dan nikmati layanan antar-jemput laundry.</p>
        <ul class="auth-features">
            <li><i class="bi bi-check-circle-fill"></i>Pilih paket sesuai kebutuhan</li>
            <li><i class="bi bi-check-circle-fill"></i>Struk digital otomatis</li>
            <li><i class="bi bi-check-circle-fill"></i>Riwayat pesanan tersimpan</li>
        </ul>
    </div>

    <div class="auth-form-side">
        <div class="auth-box">
            <h3>Buat Akun Baru</h3>
            <p class="text-muted mb-4">Isi data di bawah untuk mendaftar.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input id="name" type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required autofocus placeholder="Nama lengkap">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required placeholder="nama@email.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required placeholder="Minimal 8 karakter">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                    <input id="password-confirm" type="password" name="password_confirmation"
                           class="form-control" required placeholder="Ulangi password">
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
            </form>

            <p class="text-center mt-4 mb-0 text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-primary-custom fw-semibold">Login</a>
            </p>
        </div>
    </div>
</div>
@endsection