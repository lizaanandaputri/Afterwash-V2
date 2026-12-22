@extends('layouts.customer')

@section('title', 'Pesan Laundry')
@section('page_title', 'Pesan Laundry')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Form Pemesanan</div>
            <div class="card-body">
                <form action="{{ route('customer.order.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Layanan</label>
                        <select name="service_id" id="service_id" class="form-select" required>
                            <option value="">-- Pilih layanan --</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}/{{ $service->unit }}
                                    ({{ $service->estimated_days }} hari)
                                </option>
                            @endforeach
                        </select>
                        @if ($services->isEmpty())
                            <div class="form-text text-danger">Belum ada layanan. Hubungi admin.</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Penjemputan</label>
                        <select name="address_id" id="address_id" class="form-select" required>
                            @foreach ($addresses as $address)
                                <option value="{{ $address->id }}"
                                        data-biaya="{{ $address->biaya_jemput }}"
                                        {{ old('address_id') == $address->id ? 'selected' : '' }}>
                                    {{ $address->label_alamat }} - {{ \Illuminate\Support\Str::limit($address->alamat_lengkap, 45) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            Ingin alamat lain? <a href="{{ route('customer.address') }}" class="text-primary-custom">Kelola alamat</a>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jadwal Penjemputan</label>
                        <input type="datetime-local" name="jadwal_jemput" class="form-control"
                               value="{{ old('jadwal_jemput') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea name="catatan" class="form-control" rows="2"
                                  placeholder="Contoh: pakaian putih dipisah">{{ old('catatan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-basket me-1"></i> Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Ringkasan</div>
            <div class="card-body">
                @include('partials.laundry-location')
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Ongkos jemput</span>
                    <strong id="ringkasBiaya">-</strong>
                </div>
                <hr>
                <p class="small text-muted mb-0">
                    Harga cucian dihitung setelah pakaian ditimbang admin (berat &times; harga layanan).
                    Setelah itu struk digital dibuat dan kamu bisa membayar dengan QRIS.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const selectAddress = document.getElementById('address_id');
    const ringkas = document.getElementById('ringkasBiaya');

    function updateBiaya() {
        const biaya = selectAddress.selectedOptions[0]?.dataset.biaya;
        if (!biaya) {
            ringkas.textContent = 'Di luar jangkauan';
            ringkas.className = 'text-danger';
        } else {
            ringkas.textContent = 'Rp ' + Number(biaya).toLocaleString('id-ID');
            ringkas.className = '';
        }
    }

    selectAddress.addEventListener('change', updateBiaya);
    updateBiaya();
</script>
@endpush