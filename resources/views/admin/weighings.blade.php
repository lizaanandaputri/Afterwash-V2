@extends('layouts.admin')

@section('title', 'Penimbangan')
@section('page_title', 'Penimbangan')

@section('content')
<div class="card mb-4">
    <div class="card-header">Menunggu Ditimbang ({{ $waiting->count() }})</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th style="width:380px">Input Berat</th></tr>
            </thead>
            <tbody>
                @forelse ($waiting as $order)
                    @php $d = $order->details->first(); @endphp
                    <tr>
                        <td class="fw-semibold">{{ $order->kode_pesanan }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $d?->service?->name }}<div class="small text-muted">Rp {{ number_format($d?->harga_satuan ?? 0, 0, ',', '.') }}/{{ $d?->service?->unit }}</div></td>
                        <td>
                            <form action="{{ route('admin.weighings.store', $order) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="berat_kg" class="form-control form-control-sm" step="0.1" min="0.1"
                                       placeholder="Berat (kg)" required>
                                <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Catatan">
                                <button class="btn btn-primary btn-sm text-nowrap">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada pakaian yang menunggu ditimbang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Riwayat Penimbangan Terakhir</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Berat</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse ($done as $w)
                    <tr>
                        <td>{{ $w->order->kode_pesanan }}</td>
                        <td>{{ $w->order->user->name }}</td>
                        <td>{{ $w->berat_kg }} kg</td>
                        <td>{{ $w->waktu_timbang?->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection