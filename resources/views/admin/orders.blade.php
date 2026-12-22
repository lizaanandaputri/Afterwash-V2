@extends('layouts.admin')

@section('title', 'Data Pesanan')
@section('page_title', 'Data Pesanan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Semua Pesanan</span>
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach (['menunggu_penjemputan','dijemput','diterima_laundry','diproses','siap_diantar','dalam_pengantaran','selesai','dibatalkan'] as $s)
                    <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Jadwal Jemput</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->kode_pesanan }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->details->first()?->service?->name ?? '-' }}</td>
                        <td>{{ $order->jadwal_jemput?->format('d M Y H:i') ?? '-' }}</td>
                        <td><span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection