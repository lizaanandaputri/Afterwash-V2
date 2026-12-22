@extends('layouts.admin')

@section('title', 'Layanan & Harga')
@section('page_title', 'Layanan & Harga')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Layanan Laundry</span>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </button>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Estimasi</th>
                    <th>Deskripsi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td class="fw-semibold">{{ $service->name }}</td>
                        <td>Rp {{ number_format($service->price, 0, ',', '.') }} / {{ $service->unit }}</td>
                        <td>{{ $service->estimated_days }} hari</td>
                        <td class="text-muted">{{ $service->description ?: '-' }}</td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-outline-primary btn-sm btn-edit"
                                    data-id="{{ $service->id }}"
                                    data-name="{{ $service->name }}"
                                    data-unit="{{ $service->unit }}"
                                    data-price="{{ (int) $service->price }}"
                                    data-days="{{ $service->estimated_days }}"
                                    data-description="{{ $service->description }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus layanan {{ $service->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada layanan. Klik "Tambah Layanan" untuk membuat yang pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('admin.services.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @include('admin.partials.service-fields', ['prefix' => 'add'])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="formEdit" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @include('admin.partials.service-fields', ['prefix' => 'edit'])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const updateUrl = "{{ route('admin.services.update', ':id') }}";
    const modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('formEdit').action = updateUrl.replace(':id', btn.dataset.id);
            document.getElementById('edit_name').value = btn.dataset.name;
            document.getElementById('edit_unit').value = btn.dataset.unit;
            document.getElementById('edit_price').value = btn.dataset.price;
            document.getElementById('edit_days').value = btn.dataset.days;
            document.getElementById('edit_description').value = btn.dataset.description;
            modalEdit.show();
        });
    });
</script>
@endpush