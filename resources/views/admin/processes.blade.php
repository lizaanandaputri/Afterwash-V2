@extends('layouts.admin')

@section('title', 'Proses Pencucian')
@section('page_title', 'Proses Pencucian')

@section('content')
<div class="row g-3">
    @forelse ($orders as $order)
        @php
            $d = $order->details->first();
            $paid = $order->transaction?->payments->first()?->payment_status === 'paid';
            $current = $order->processes->whereNull('waktu_selesai')->sortBy('id')->first();
        @endphp
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <span>{{ $order->kode_pesanan }}</span>
                    <span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-1">{{ $order->user->name }} &middot; {{ $d?->service?->name }} &middot; {{ $order->weighing?->berat_kg }} kg</p>

                    @if ($order->status_pesanan === 'diterima_laundry')
                        @if ($paid)
                            <form action="{{ route('admin.processes.start', $order) }}" method="POST" class="mt-3">
                                @csrf
                                <button class="btn btn-primary">Mulai Proses Laundry</button>
                            </form>
                        @else
                            <div class="alert alert-warning small mt-3 mb-0">
                                Belum lunas. Konfirmasi pembayaran di menu
                                <a href="{{ route('admin.transactions') }}">Transaksi</a> dulu.
                            </div>
                        @endif
                    @else
                        <div class="my-3 d-flex flex-wrap gap-2">
                            @foreach ($order->processes->sortBy('id') as $p)
                                @if ($p->waktu_selesai)
                                    <span class="badge text-bg-success"><i class="bi bi-check2"></i> {{ ucfirst($p->tahap) }}</span>
                                @elseif ($current && $p->id === $current->id)
                                    <span class="badge text-bg-primary">{{ ucfirst($p->tahap) }} (berjalan)</span>
                                @else
                                    <span class="badge text-bg-light border text-muted">{{ ucfirst($p->tahap) }}</span>
                                @endif
                            @endforeach
                        </div>

                        @if ($current)
                            <form action="{{ route('admin.processes.advance', $order) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Catatan (opsional)">
                                <button class="btn btn-primary btn-sm text-nowrap">Selesaikan {{ ucfirst($current->tahap) }}</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-muted py-5">
                Tidak ada pesanan yang menunggu atau sedang diproses.
            </div></div>
        </div>
    @endforelse
</div>
@endsection