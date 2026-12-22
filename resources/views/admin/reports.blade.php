@extends('layouts.admin')

@section('title', 'Laporan')
@section('page_title', 'Laporan')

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
    $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
@endphp

<form method="GET" class="d-flex gap-2 mb-4 no-print flex-wrap">
    <select name="bulan" class="form-select" style="max-width:180px">
        @foreach ($bulan as $n => $nama)
            <option value="{{ $n }}" {{ $month == $n ? 'selected' : '' }}>{{ $nama }}</option>
        @endforeach
    </select>
    <input type="number" name="tahun" class="form-control" style="max-width:110px" value="{{ $year }}" min="2020" max="2100">
    <button class="btn btn-primary">Tampilkan</button>
    <button type="button" onclick="window.print()" class="btn btn-outline-primary ms-auto"><i class="bi bi-printer me-1"></i> Cetak</button>
</form>

<h5 class="mb-3">Laporan {{ $bulan[$month] }} {{ $year }}</h5>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card"><div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div><p class="stat-label">Pendapatan (lunas)</p><p class="stat-value fs-4">Rp {{ number_format($revenue, 0, ',', '.') }}</p></div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="stat-icon"><i class="bi bi-bag"></i></div>
            <div><p class="stat-label">Total Pesanan</p><p class="stat-value">{{ $totalOrders }}</p></div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="stat-icon"><i class="bi bi-speedometer"></i></div>
            <div><p class="stat-label">Total Cucian</p><p class="stat-value">{{ $totalKg + 0 }} kg</p></div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Pesanan per Status</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <tbody>
                        @forelse ($byStatus as $status => $total)
                            <tr><td>{{ ucwords(str_replace('_', ' ', $status)) }}</td><td class="text-end fw-semibold">{{ $total }}</td></tr>
                        @empty
                            <tr><td class="text-center text-muted py-3">Tidak ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Per Layanan</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Layanan</th><th class="text-end">Pesanan</th><th class="text-end">Kg</th><th class="text-end">Omzet</th></tr></thead>
                    <tbody>
                        @forelse ($byService as $s)
                            <tr>
                                <td>{{ $s->name }}</td>
                                <td class="text-end">{{ $s->jumlah }}</td>
                                <td class="text-end">{{ $s->kg + 0 }}</td>
                                <td class="text-end">Rp {{ number_format($s->omzet, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Transaksi Lunas</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>No. Struk</th><th>Pesanan</th><th>Pelanggan</th><th>Dibayar</th><th class="text-end">Total</th></tr></thead>
            <tbody>
                @forelse ($transactions as $t)
                    <tr>
                        <td>{{ $t->receipt?->nomor_struk }}</td>
                        <td>{{ $t->order->kode_pesanan }}</td>
                        <td>{{ $t->order->user->name }}</td>
                        <td>{{ $t->payments->first()?->paid_at?->format('d M Y H:i') }}</td>
                        <td class="text-end">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada transaksi lunas pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection