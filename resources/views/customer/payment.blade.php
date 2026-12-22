@extends('layouts.customer')

@section('title', 'Pembayaran')
@section('page_title', 'Pembayaran')

@section('content')
@forelse ($transactions as $t)
    @php
        $pay = $t->payments->first();
        $paid = $pay?->payment_status === 'paid';
        $kurang = $pay ? max(0, $t->total_harga - ($paid ? $pay->amount : 0)) : $t->total_harga;
    @endphp
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ $t->order->kode_pesanan }}</span>
            <span class="badge text-bg-{{ $paid ? 'success' : 'warning' }}">
                {{ $paid ? 'Lunas' : ($pay?->payment_status === 'partial' ? 'Sebagian' : 'Belum bayar') }}
            </span>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="text-muted small">Total tagihan</div>
                    <div class="fs-4 fw-bold mb-2">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</div>
                    <a href="{{ route('customer.payment.show', $t) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-receipt me-1"></i> Lihat Struk
                    </a>
                    @unless ($paid)
                        <p class="small text-muted mt-3 mb-0">
                            Scan QRIS di samping dan bayar sebesar total tagihan. Setelah pembayaran diterima,
                            admin akan mengonfirmasi dan statusnya berubah jadi Lunas.
                        </p>
                    @endunless
                </div>
                @unless ($paid)
                    <div class="col-md-4 text-center">
                        {{-- Ganti file public/images/qris.png dengan gambar QRIS usahamu --}}
                        <img src="{{ asset('images/qris.png') }}" alt="QRIS" class="img-fluid rounded border"
                             style="max-width:220px"
                             onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'border rounded p-4 text-muted small',textContent:'Gambar QRIS belum dipasang (public/images/qris.png)'}))">
                    </div>
                @endunless
            </div>
        </div>
    </div>
@empty
    <div class="card"><div class="card-body text-center text-muted py-5">
        Belum ada tagihan. Tagihan muncul setelah pakaianmu ditimbang admin.
    </div></div>
@endforelse
@endsection