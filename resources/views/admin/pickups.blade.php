@extends('layouts.admin')

@section('title', 'Penjemputan')
@section('page_title', 'Penjemputan')

@section('content')
<div class="card">
    <div class="card-header">Pesanan Menunggu Dijemput ({{ $orders->count() }})</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Alamat</th><th>Jadwal</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php $st = $order->pickup?->status_jemput ?? 'menunggu'; @endphp
                    <tr>
                        <td class="fw-semibold">{{ $order->kode_pesanan }}</td>
                        <td>{{ $order->user->name }}<div class="small text-muted">{{ $order->address->no_hp }}</div></td>
                        <td style="max-width:260px">
                            {{ \Illuminate\Support\Str::limit($order->address->alamat_lengkap, 70) }}
                            @if ($order->address->link_maps)
                                <a href="{{ $order->address->link_maps }}" target="_blank" rel="noopener noreferrer" class="d-block small">Buka Maps</a>
                            @endif
                        </td>
                        <td>{{ $order->jadwal_jemput?->format('d M Y H:i') }}</td>
                        <td><span class="badge text-bg-secondary">{{ ucwords(str_replace('_', ' ', $st)) }}</span></td>
                        <td class="text-end">
                            <form action="{{ route('admin.pickups.update', $order) }}" method="POST" class="d-inline-flex gap-1">
                                @csrf
                                @if ($st !== 'dalam_perjalanan')
                                    <button name="aksi" value="berangkat" class="btn btn-outline-primary btn-sm">Berangkat</button>
                                @endif
                                <button name="aksi" value="berhasil" class="btn btn-primary btn-sm">Berhasil Dijemput</button>
                                <button name="aksi" value="gagal" class="btn btn-outline-danger btn-sm">Gagal</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pesanan yang menunggu dijemput.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection