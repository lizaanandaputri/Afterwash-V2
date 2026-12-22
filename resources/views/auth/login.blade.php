@extends('layouts.app')

@section('title', 'Login')

@push('styles')
    <link href="{{ asset('css/laundry.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-side">
        <div class="brand-big"><i class="bi bi-droplet-fill"></i> Program Laundry</div>
        <h1>Laundry bersih,<br>tanpa repot.</h1>
        <p>Pesan, jemput, dan pantau cucianmu dari satu tempat.</p>
        <ul class="auth-features">
            <li><i class="bi bi-check-circle-fill"></i>Penjemputan langsung ke rumah</li>
            <li><i class="bi bi-check-circle-fill"></i>Pantau proses cucian secara real-time</li>
            <li><i class="bi bi-check-circle-fill"></i>Pembayaran praktis dengan QRIS</li>
        </ul>
    </div>

    <div class="auth-form-side">
        <div class="auth-box">
            <h3>Selamat Datang</h3>
            <p class="text-muted mb-4">Silakan login untuk melanjutkan.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required placeholder="Masukkan password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-primary-custom">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>

            <p class="text-center mt-4 mb-0 text-muted">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-primary-custom fw-semibold">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection