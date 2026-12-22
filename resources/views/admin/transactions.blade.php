@extends('layouts.admin')

@section('title', 'Transaksi')
@section('page_title', 'Transaksi')

@section('content')
<div class="card">
    <div class="card-header">Daftar Transaksi</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr><th>No. Struk</th><th>Pesanan</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($transactions as $t)
                    @php $paid = $t->payments->first()?->payment_status === 'paid'; @endphp
                    <tr>
                        <td class="fw-semibold">{{ $t->receipt?->nomor_struk ?? '-' }}</td>
                        <td>{{ $t->order->kode_pesanan }}</td>
                        <td>{{ $t->order->user->name }}</td>
                        <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge text-bg-{{ $paid ? 'success' : 'warning' }}">{{ $paid ? 'Lunas' : 'Belum bayar' }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.transactions.show', $t) }}" class="btn btn-outline-primary btn-sm">Struk</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi. Transaksi dibuat otomatis setelah penimbangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection