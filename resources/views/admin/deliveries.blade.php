@extends('layouts.admin')

@section('title', 'Pengantaran')
@section('page_title', 'Pengantaran')

@section('content')
<div class="row g-3 mb-4">
    @forelse ($orders as $order)
        @php
            $dv = $order->delivery;
            $trx = $order->transaction;
            $pay = $trx?->payments->first();
            $paid = $pay?->payment_status === 'paid';
        @endphp
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <span>{{ $order->kode_pesanan }}</span>
                    <span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>{{ $order->user->name }}</strong> &middot; {{ $order->address->no_hp }}</p>
                    <p class="mb-1 small">{{ $order->address->alamat_lengkap }}</p>
                    @if ($order->address->link_maps)
                        <a href="{{ $order->address->link_maps }}" target="_blank" rel="noopener noreferrer" class="small">Buka Google Maps</a>
                    @endif
                    <p class="small mt-2 mb-2">
                        Tagihan: <strong>Rp {{ number_format($trx?->total_harga ?? 0, 0, ',', '.') }}</strong>
                        <span class="badge text-bg-{{ $paid ? 'success' : 'warning' }}">
                            {{ $paid ? 'Lunas' : ($pay?->payment_status === 'partial' ? 'Sebagian' : 'Belum bayar') }}
                        </span>
                    </p>

                    @if ($order->status_pesanan === 'siap_diantar')
                        <form action="{{ route('admin.deliveries.store', $order) }}" method="POST" class="row g-2">
                            @csrf
                            <div class="col-sm-6">
                                <label class="form-label small mb-1">Jadwal antar</label>
                                <input type="datetime-local" name="jadwal_antar" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small mb-1">Ongkos antar (Rp)</label>
                                <input type="number" name="biaya_antar" class="form-control form-control-sm" min="0" step="500"
                                       value="{{ $trx?->biaya_antar > 0 ? (int) $trx->biaya_antar : (int) $order->biaya_jemput }}" required>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-outline-primary btn-sm">
                                    {{ $dv ? 'Jadwalkan Ulang' : 'Jadwalkan Pengantaran' }}
                                </button>
                            </div>
                        </form>

                        @if ($dv && $dv->status_antar === 'ditugaskan')
                            <div class="small text-muted mt-2">Dijadwalkan: {{ $dv->jadwal_antar?->format('d M Y H:i') }}</div>
                            <form action="{{ route('admin.deliveries.update', $order) }}" method="POST" class="mt-2">
                                @csrf
                                <button name="aksi" value="berangkat" class="btn btn-primary btn-sm">Berangkat Mengantar</button>
                            </form>
                        @endif
                    @else
                        <form action="{{ route('admin.deliveries.update', $order) }}" method="POST" class="d-flex flex-wrap gap-2">
                            @csrf
                            <input type="text" name="nama_penerima" class="form-control form-control-sm" style="max-width:200px"
                                   placeholder="Nama penerima">
                            <button name="aksi" value="berhasil" class="btn btn-primary btn-sm">Berhasil Diterima</button>
                            <button name="aksi" value="gagal" class="btn btn-outline-danger btn-sm">Gagal</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-muted py-5">
                Tidak ada pesanan yang siap diantar.
            </div></div>
        </div>
    @endforelse
</div>

<div class="card">
    <div class="card-header">Pengantaran Selesai Terakhir</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Penerima</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse ($done as $dv)
                    <tr>
                        <td>{{ $dv->order->kode_pesanan }}</td>
                        <td>{{ $dv->order->user->name }}</td>
                        <td>{{ $dv->nama_penerima }}</td>
                        <td>{{ $dv->tanggal_diterima?->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection