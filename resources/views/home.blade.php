@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Buat Pesanan Laundry --}}
    <div class="card mb-4">
        <div class="card-header">Buat Pesanan Laundry</div>
        <div class="card-body">
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Layanan</label>
                    <select name="service_id" class="form-control" required>
                        <option value="">-- Pilih Layanan --</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }} / {{ $service->unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="qris" selected>QRIS</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan Cucian (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
            </form>
        </div>
    </div>

    {{-- Daftar Pesanan Saya --}}
    <div class="card">
        <div class="card-header">Riwayat Pesanan Saya</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Layanan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Status Cucian</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->order_code }}</td>
                            <td>{{ $order->service_name }}</td>
                            <td>
                                {{ $order->quantity > 0 ? $order->quantity . ' ' . $order->unit : 'Menunggu timbang' }}
                            </td>
                            <td>
                                {{ $order->subtotal > 0 ? 'Rp ' . number_format($order->subtotal, 0, ',', '.') : 'Menunggu timbang' }}
                            </td>
                            <td>{{ $order->status }}</td>
                            <td>{{ strtoupper($order->payment_method) }} ({{ $order->payment_status }})</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection