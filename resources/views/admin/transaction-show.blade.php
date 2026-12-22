@extends('layouts.admin')

@section('title', 'Struk')
@section('page_title', 'Struk Digital')

@push('styles')
<style>
    @media print {
        .sidebar, .topbar, .app-footer, .no-print, .sidebar-overlay { display: none !important; }
        .main-wrap { margin: 0 !important; }
        .card { box-shadow: none !important; }
    }
</style>
@endpush

@section('content')
@php
    $order = $transaction->order;
    $detail = $order->details->first();
    $payment = $transaction->payments->first();
    $paid = $payment?->payment_status === 'paid';
    $shop = config('laundry');
@endphp
<div class="mx-auto" style="max-width:560px">
    <div class="card">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <h5 class="fw-bold mb-0">{{ $shop['name'] }}</h5>
                @if ($shop['address'])<div class="small text-muted">{{ $shop['address'] }}</div>@endif
                @if ($shop['phone'])<div class="small text-muted">{{ $shop['phone'] }}</div>@endif
            </div>
            <hr>
            <div class="d-flex justify-content-between small"><span>No. Struk</span><strong>{{ $transaction->receipt?->nomor_struk }}</strong></div>
            <div class="d-flex justify-content-between small"><span>Pesanan</span><strong>{{ $order->kode_pesanan }}</strong></div>
            <div class="d-flex justify-content-between small"><span>Pelanggan</span><span>{{ $order->user->name }}</span></div>
            <div class="d-flex justify-content-between small"><span>Tanggal</span><span>{{ $transaction->tanggal_transaksi->format('d M Y H:i') }}</span></div>
            <hr>
            <div class="d-flex justify-content-between">
                <span>{{ $detail?->service?->name }}<br>
                    <small class="text-muted">{{ $detail?->quantity + 0 }} {{ $detail?->service?->unit }} &times; Rp {{ number_format($detail?->harga_satuan ?? 0, 0, ',', '.') }}</small></span>
                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mt-2"><span>Ongkos jemput</span><span>Rp {{ number_format($transaction->biaya_jemput, 0, ',', '.') }}</span></div>
            @if ($transaction->biaya_antar > 0)
                <div class="d-flex justify-content-between"><span>Ongkos antar</span><span>Rp {{ number_format($transaction->biaya_antar, 0, ',', '.') }}</span></div>
            @endif
            @if ($transaction->diskon > 0)
                <div class="d-flex justify-content-between"><span>Diskon</span><span>- Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</span></div>
            @endif
            <hr>
            <div class="d-flex justify-content-between fs-5 fw-bold"><span>Total</span><span>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span></div>
            <div class="text-center mt-3">
                <span class="badge text-bg-{{ $paid ? 'success' : 'warning' }} fs-6">{{ $paid ? 'LUNAS (QRIS)' : 'BELUM DIBAYAR' }}</span>
                @if ($paid && $payment->paid_at)<div class="small text-muted mt-1">Dibayar {{ $payment->paid_at->format('d M Y H:i') }}</div>@endif
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-3 no-print">
        <button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer me-1"></i> Cetak</button>
        @unless ($paid)
            <form action="{{ route('admin.transactions.pay', $transaction) }}" method="POST"
                  onsubmit="return confirm('Konfirmasi pembayaran ini sudah diterima?')">
                @csrf
                <button class="btn btn-primary">Konfirmasi Pembayaran Lunas</button>
            </form>
        @endunless
        <a href="{{ route('admin.transactions') }}" class="btn btn-light ms-auto">Kembali</a>
    </div>
</div>
@endsection