@extends('layouts.customer')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="card p-4 mb-4" style="background: linear-gradient(120deg, var(--navy), var(--primary)); color:#fff;">
    <h4 class="mb-1">Halo, {{ auth()->user()->name }}!</h4>
    <p class="mb-3" style="color:#d6e6f7;">Siap mencuci hari ini? Pesan laundry dengan penjemputan ke rumahmu.</p>
    <div>
        @if (Route::has('customer.order'))
            <a href="{{ route('customer.order') }}" class="btn btn-light fw-semibold">
                <i class="bi bi-basket me-1"></i> Pesan Laundry
            </a>
        @else
            <button class="btn btn-light fw-semibold" disabled>
                <i class="bi bi-basket me-1"></i> Pesan Laundry (segera hadir)
            </button>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-bag"></i></div>
            <div>
                <p class="stat-label">Total Pesanan</p>
                <p class="stat-value">{{ $totalOrders }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <p class="stat-label">Pesanan Aktif</p>
                <p class="stat-value">{{ $activeOrders }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
            <div>
                <p class="stat-label">Pesanan Selesai</p>
                <p class="stat-value">{{ $doneOrders }}</p>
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
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->kode_pesanan }}</td>
                        <td>{{ $order->tanggal_pesan->format('d M Y H:i') }}</td>
                        <td><span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection