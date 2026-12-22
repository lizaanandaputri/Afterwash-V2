@php $shop = config('laundry'); @endphp

<div class="alert alert-primary small mb-3">
    <div class="fw-semibold mb-1"><i class="bi bi-shop me-1"></i> {{ $shop['name'] }}</div>

    @if ($shop['address'])
        <div>{{ $shop['address'] }}</div>
    @else
        <div class="text-danger">Alamat laundry belum diatur.</div>
    @endif

    @if ($shop['phone'])
        <div class="mt-1"><i class="bi bi-telephone me-1"></i>{{ $shop['phone'] }}</div>
    @endif

    @if ($shop['maps_link'])
        <a href="{{ $shop['maps_link'] }}" target="_blank" rel="noopener noreferrer"
           class="btn btn-primary btn-sm mt-2">
            <i class="bi bi-geo-alt me-1"></i> Buka lokasi laundry
        </a>
    @endif
</div>