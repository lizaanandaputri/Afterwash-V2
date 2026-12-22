<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        return view('customer.address', [
            'addresses' => Auth::user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label_alamat'   => 'required|string|max:50',
            'nama_penerima'  => 'required|string|max:100',
            'no_hp'          => 'required|string|max:15',
            'alamat_lengkap' => 'required_without:link_maps|nullable|string',
            'link_maps'      => [
                'required_without:alamat_lengkap',
                'nullable',
                'string',
                'max:500',
                'regex:/^https?:\/\/(www\.)?(google\.[a-z.]+\/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl|goo\.gl\/maps)/i',
            ],
            'patokan'        => 'nullable|string',
            'jarak_km'       => 'required|numeric|min:0|max:5',
        ], [
            'alamat_lengkap.required_without' => 'Isi alamat lengkap atau link Google Maps.',
            'link_maps.required_without'      => 'Isi alamat lengkap atau link Google Maps.',
            'link_maps.regex'                 => 'Link harus berupa link Google Maps (contoh: https://maps.app.goo.gl/...).',
            'jarak_km.max'                    => 'Alamat di luar jangkauan layanan (maksimal 5 km).',
        ]);

        // Kolom alamat_lengkap wajib di database, jadi beri teks pengganti jika hanya link yang diisi
        $data['alamat_lengkap'] = $data['alamat_lengkap'] ?? 'Lokasi sesuai link Google Maps';

        $user = Auth::user();
        $makeDefault = $user->addresses()->count() === 0 || $request->boolean('is_default');

        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create($data + ['is_default' => $makeDefault]);

        return back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function destroy(Address $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        try {
            $address->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Alamat tidak bisa dihapus karena sudah dipakai di pesanan.');
        }

        return back()->with('success', 'Alamat berhasil dihapus.');
    }
}