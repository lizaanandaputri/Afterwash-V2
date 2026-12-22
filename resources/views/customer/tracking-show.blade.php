@extends('layouts.customer')

@section('title', 'Detail Pesanan')
@section('page_title', 'Detail Pesanan')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>{{ $order->kode_pesanan }}</span>
                <span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Layanan:</strong> {{ $order->details->first()?->service?->name }}</p>
                <p class="mb-1"><strong>Jadwal jemput:</strong> {{ $order->jadwal_jemput?->format('d M Y H:i') }}</p>
                <p class="mb-1"><strong>Berat:</strong> {{ $order->weighing ? $order->weighing->berat_kg . ' kg' : 'Belum ditimbang' }}</p>
                @if ($order->delivery?->jadwal_antar)
                    <p class="mb-1"><strong>Jadwal antar:</strong> {{ $order->delivery->jadwal_antar->format('d M Y H:i') }}</p>
                @endif

                @if ($order->processes->isNotEmpty())
                    <hr>
                    <div class="fw-semibold mb-2">Tahap Pencucian</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($order->processes->sortBy('id') as $p)
                            <span class="badge {{ $p->waktu_selesai ? 'text-bg-success' : ($p->waktu_mulai ? 'text-bg-primary' : 'text-bg-light border text-muted') }}">
                                {{ ucfirst($p->tahap) }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <a href="{{ route('customer.tracking') }}" class="btn btn-light mt-3">Kembali</a>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Riwayat Status</div>
            <div class="card-body">
                @forelse ($order->statusHistories->sortByDesc('waktu') as $h)
                    <div class="mb-3">
                        <div class="fw-semibold">{{ ucwords(str_replace('_', ' ', $h->status)) }}</div>
                        <div class="small text-muted">{{ $h->waktu->format('d M Y H:i') }}</div>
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