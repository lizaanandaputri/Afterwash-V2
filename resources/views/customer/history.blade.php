@extends('layouts.customer')

@section('title', 'Riwayat Pesanan')
@section('page_title', 'Riwayat Pesanan')

@section('content')
@forelse ($orders as $order)
    @php
        $trx = $order->transaction;
        $paid = $trx?->payments->first()?->payment_status === 'paid';
    @endphp
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ $order->kode_pesanan }}</span>
            <span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1">{{ $order->details->first()?->service?->name }}</p>
                    <p class="small text-muted mb-0">{{ $order->tanggal_pesan->format('d M Y H:i') }}</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    @if ($trx)
                        <div class="fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                            <span class="badge text-bg-{{ $paid ? 'success' : 'warning' }}">{{ $paid ? 'Lunas' : 'Belum bayar' }}</span></div>
                        <a href="{{ route('customer.payment.show', $trx) }}" class="small">Lihat struk</a>
                    @else
                        <span class="small text-muted">Menunggu penimbangan</span>
                    @endif
                </div>
            </div>

            @if ($order->status_pesanan === 'selesai')
                <hr>
                @if ($order->review)
                    <div class="small">
                        Ulasanmu:
                        <span class="text-warning">{{ str_repeat('★', $order->review->rating) }}</span><span class="text-muted">{{ str_repeat('★', 5 - $order->review->rating) }}</span>
                        @if ($order->review->komentar)<div class="text-muted">{{ $order->review->komentar }}</div>@endif
                    </div>
                @else
                    <form action="{{ route('customer.history.review', $order) }}" method="POST" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-sm-3">
                            <label class="form-label small mb-1">Rating</label>
                            <select name="rating" class="form-select form-select-sm" required>
                                <option value="">Pilih</option>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} bintang</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-sm-7">
                            <label class="form-label small mb-1">Komentar (opsional)</label>
                            <input type="text" name="komentar" class="form-control form-control-sm" maxlength="500">
                        </div>
                        <div class="col-sm-2">
                            <button class="btn btn-primary btn-sm w-100">Kirim</button>
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>
@empty
    <div class="card"><div class="card-body text-center text-muted py-5">
        Belum ada pesanan. <a href="{{ route('customer.order') }}">Pesan laundry</a>
    </div></div>
@endforelse
@endsection