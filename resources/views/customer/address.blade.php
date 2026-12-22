@extends('layouts.customer')

@section('title', 'Alamat Saya')
@section('page_title', 'Alamat Saya')

@section('content')
<div class="row g-4">
    {{-- Daftar alamat --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Alamat Tersimpan</div>
            <div class="card-body">
                @forelse ($addresses as $address)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="fw-semibold">{{ $address->label_alamat }}</span>
                                @if ($address->is_default)
                                    <span class="badge text-bg-primary ms-1">Utama</span>
                                @endif
                                <div class="small text-muted">{{ $address->nama_penerima }} &middot; {{ $address->no_hp }}</div>
                            </div>
                            <form action="{{ route('customer.address.destroy', $address) }}" method="POST"
                                  onsubmit="return confirm('Hapus alamat ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>

                        <p class="mb-1 mt-2">{{ $address->alamat_lengkap }}</p>

                        @if ($address->patokan)
                            <p class="small text-muted mb-1">Patokan: {{ $address->patokan }}</p>
                        @endif

                        @if ($address->link_maps)
                            <a href="{{ $address->link_maps }}" target="_blank" rel="noopener noreferrer"
                               class="btn btn-outline-primary btn-sm mb-2">
                                <i class="bi bi-geo-alt me-1"></i> Buka di Google Maps
                            </a>
                        @endif

                        <p class="small mb-0">
                            Jarak: <strong>{{ rtrim(rtrim(number_format($address->jarak_km, 2, ',', '.'), '0'), ',') }} km</strong>
                            &middot; Ongkos jemput:
                            <strong class="text-primary-custom">
                                {{ $address->biaya_jemput ? 'Rp ' . number_format($address->biaya_jemput, 0, ',', '.') : 'Di luar jangkauan' }}
                            </strong>
                        </p>
                    </div>
                @empty
                    <p class="text-center text-muted py-4 mb-0">Belum ada alamat. Tambahkan lewat form di samping.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Form tambah --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Tambah Alamat</div>
            <div class="card-body">
            @include('partials.laundry-location')
                <form action="{{ route('customer.address.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Label Alamat</label>
                        <input type="text" name="label_alamat" class="form-control"
                               value="{{ old('label_alamat') }}" placeholder="Rumah / Kos / Kantor" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="nama_penerima" class="form-control"
                               value="{{ old('nama_penerima', auth()->user()->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat_lengkap" class="form-control" rows="3"
                                  placeholder="Jalan, nomor, RT/RW, kelurahan, kecamatan">{{ old('alamat_lengkap') }}</textarea>
                    </div>

                    <div class="text-center small text-muted mb-3">&mdash; dan / atau &mdash;</div>

                    <div class="mb-3">
                        <label class="form-label">Link Google Maps</label>
                        <input type="url" name="link_maps" class="form-control"
                               value="{{ old('link_maps') }}" placeholder="https://maps.app.goo.gl/...">
                        <div class="form-text">
                            Buka Google Maps, pilih lokasimu, klik <strong>Bagikan</strong>, lalu <strong>Salin link</strong>.
                            Isi alamat lengkap atau link ini (boleh keduanya).
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Patokan (opsional)</label>
                        <input type="text" name="patokan" class="form-control"
                               value="{{ old('patokan') }}" placeholder="Dekat masjid, pagar hijau, dll.">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Perkiraan Jarak dari Laundry (km)</label>
                        <input type="number" name="jarak_km" id="jarak_km" class="form-control"
                               value="{{ old('jarak_km') }}" min="0" max="5" step="0.1" placeholder="Contoh: 2.5" required>
                        <div class="form-text">
                            Cek di Google Maps: pilih <strong>Rute</strong> dari lokasi laundry ke alamatmu, lalu lihat jarak (km).
                        </div>
                    </div>
                    <div id="infoBiaya" class="alert alert-light border small py-2">
                        Isi jarak untuk melihat ongkos jemput.
                    </div>
                    <p class="small text-muted">
                        Tarif: 0&ndash;3 km Rp5.000 &middot; di atas 3&ndash;5 km Rp15.000 &middot; di atas 5 km di luar jangkauan.
                    </p>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1">
                        <label class="form-check-label" for="is_default">Jadikan alamat utama</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Simpan Alamat</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const jarak = document.getElementById('jarak_km');
    const info = document.getElementById('infoBiaya');

    jarak.addEventListener('input', () => {
        const km = parseFloat(jarak.value);
        if (isNaN(km)) {
            info.textContent = 'Isi jarak untuk melihat ongkos jemput.';
        } else if (km <= 3) {
            info.textContent = 'Ongkos jemput: Rp5.000';
        } else if (km <= 5) {
            info.textContent = 'Ongkos jemput: Rp15.000';
        } else {
            info.textContent = 'Di luar jangkauan layanan (maksimal 5 km).';
        }
    });
</script>
@endpush