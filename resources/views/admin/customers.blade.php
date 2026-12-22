@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')

@section('content')
<div class="card">
    <div class="card-header">Daftar Pelanggan ({{ $customers->count() }})</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th class="text-center">Total Pesanan</th></tr>
            </thead>
            <tbody>
                @forelse ($customers as $c)
                    <tr>
                        <td class="fw-semibold">{{ $c->name }}</td>
                        <td>{{ $c->email }}</td>
                        <td>{{ $c->created_at->format('d M Y') }}</td>
                        <td class="text-center">{{ $c->orders_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection