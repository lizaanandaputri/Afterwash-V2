@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page_title', 'Detail Pesanan')

@section('content')
@php $detail = $order->details->first(); @endphp
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>{{ $order->kode_pesanan }}</span>
                <span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Pelanggan:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
                <p class="mb-1"><strong>Layanan:</strong> {{ $detail?->service?->name ?? '-' }}
                    @if ($detail) (Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}/{{ $detail->service->unit }}) @endif
                </p>
                <p class="mb-1"><strong>Jadwal jemput:</strong> {{ $order->jadwal_jemput?->format('d M Y H:i') }}</p>
                <p class="mb-1"><strong>Berat:</strong> {{ $order->weighing ? $order->weighing->berat_kg . ' kg' : 'Belum ditimbang' }}</p>
                <p class="mb-1"><strong>Catatan:</strong> {{ $order->catatan ?: '-' }}</p>
                <hr>
                <p class="mb-1"><strong>Alamat:</strong> {{ $order->address->alamat_lengkap }}</p>
                <p class="mb-1"><strong>Penerima:</strong> {{ $order->address->nama_penerima }} &middot; {{ $order->address->no_hp }}</p>
                @if ($order->address->patokan)
                    <p class="mb-1"><strong>Patokan:</strong> {{ $order->address->patokan }}</p>
                @endif
                @if ($order->address->link_maps)
                    <a href="{{ $order->address->link_maps }}" target="_blank" rel="noopener noreferrer"
                       class="btn btn-outline-primary btn-sm mt-1"><i class="bi bi-geo-alt me-1"></i> Buka Google Maps</a>
                @endif
                <p class="small mt-2 mb-0">Jarak: {{ $order->jarak_km }} km &middot; Ongkos jemput: Rp {{ number_format($order->biaya_jemput, 0, ',', '.') }}</p>
            </div>
        </div>

        @if ($order->transaction)
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total tagihan</div>
                        <div class="fs-5 fw-bold">Rp {{ number_format($order->transaction->total_harga, 0, ',', '.') }}</div>
                    </div>
                    <a href="{{ route('admin.transactions.show', $order->transaction) }}" class="btn btn-primary">Lihat Struk</a>
                </div>
            </div>
        @endif

        @if (in_array($order->status_pesanan, ['menunggu_penjemputan', 'dijemput']))
            <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" class="mt-3"
                  onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                <button class="btn btn-outline-danger">Batalkan Pesanan</button>
            </form>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Riwayat Status</div>
            <div class="card-body">
                @forelse ($order->statusHistories->sortByDesc('waktu') as $h)
                    <div class="mb-3">
                        <div class="fw-semibold">{{ ucwords(str_replace('_', ' ', $h->status)) }}</div>
                        <div class="small text-muted">{{ $h->waktu->format('d M Y H:i') }}@if($h->user) &middot; {{ $h->user->name }}@endif</div>
                        @if ($h->keterangan)<div class="small">{{ $h->keterangan }}</div>@endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada riwayat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection