@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div>
                <p class="stat-label">Total Pelanggan</p>
                <p class="stat-value">{{ $totalCustomers }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-box-arrow-in-down"></i></div>
            <div>
                <p class="stat-label">Menunggu Dijemput</p>
                <p class="stat-value">{{ $waitingPickup }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-water"></i></div>
            <div>
                <p class="stat-label">Sedang Diproses</p>
                <p class="stat-value">{{ $inProcess }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
            <div>
                <p class="stat-label">Selesai Bulan Ini</p>
                <p class="stat-value">{{ $doneThisMonth }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Pesanan Terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->kode_pesanan }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->tanggal_pesan->format('d M Y H:i') }}</td>
                        <td><span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection