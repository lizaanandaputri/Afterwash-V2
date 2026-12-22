@extends('layouts.customer')

@section('title', 'Tracking Pesanan')
@section('page_title', 'Tracking Pesanan')

@section('content')
@php
    $steps = ['menunggu_penjemputan' => 'Dipesan', 'dijemput' => 'Dijemput', 'diterima_laundry' => 'Ditimbang',
              'diproses' => 'Diproses', 'siap_diantar' => 'Siap Diantar', 'dalam_pengantaran' => 'Diantar', 'selesai' => 'Selesai'];
    $keys = array_keys($steps);
@endphp

@forelse ($orders as $order)
    @php $idx = array_search($order->status_pesanan, $keys); @endphp
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ $order->kode_pesanan }}</span>
            <span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach ($steps as $key => $label)
                    @php $i = array_search($key, $keys); @endphp
                    <span class="badge {{ $i < $idx ? 'text-bg-success' : ($i == $idx ? 'text-bg-primary' : 'text-bg-light border text-muted') }}">
                        {{ $label }}
                    </span>
                @endforeach
            </div>
            <p class="small text-muted mb-2">{{ $order->details->first()?->service?->name }}</p>
            <a href="{{ route('customer.tracking.show', $order) }}" class="btn btn-outline-primary btn-sm">Lihat detail</a>
        </div>
    </div>
@empty
    <div class="card"><div class="card-body text-center text-muted py-5">
        Tidak ada pesanan aktif. <a href="{{ route('customer.order') }}">Pesan laundry</a>
    </div></div>
@endforelse
@endsection