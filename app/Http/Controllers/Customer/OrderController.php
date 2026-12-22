<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatusHistory;
use App\Models\Pickup;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create()
    {
        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->get();

        if ($addresses->isEmpty()) {
            return redirect()->route('customer.address')
                ->with('error', 'Tambahkan alamat penjemputan dulu sebelum memesan.');
        }

        return view('customer.order', [
            'addresses' => $addresses,
            'services'  => Service::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'address_id'    => 'required|integer',
            'service_id'    => 'required|exists:services,id',
            'jadwal_jemput' => 'required|date|after:now',
            'catatan'       => 'nullable|string',
        ]);

        // Pastikan alamat milik customer yang sedang login
        $address = Address::where('user_id', Auth::id())->findOrFail($data['address_id']);
        $biaya = $address->biaya_jemput;

        if ($biaya === null) {
            return back()->withInput()->with('error', 'Alamat ini di luar jangkauan layanan (maksimal 5 km).');
        }

        $service = Service::findOrFail($data['service_id']);

        $order = DB::transaction(function () use ($data, $address, $service, $biaya) {
            // Kode unik, dicek supaya tidak kembar
            do {
                $kode = 'LND-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            } while (Order::where('kode_pesanan', $kode)->exists());

            $order = Order::create([
                'kode_pesanan'   => $kode,
                'user_id'        => Auth::id(),
                'address_id'     => $address->id,
                'tanggal_pesan'  => now(),
                'jadwal_jemput'  => $data['jadwal_jemput'],
                'catatan'        => $data['catatan'] ?? null,
                'jarak_km'       => $address->jarak_km,
                'biaya_jemput'   => $biaya,
                'status_pesanan' => 'menunggu_penjemputan',
            ]);

            // Berat belum diketahui, diisi admin saat penimbangan
            OrderDetail::create([
                'order_id'     => $order->id,
                'order_code'   => $kode,
                'user_id'      => Auth::id(),
                'service_id'   => $service->id,
                'harga_satuan' => $service->price,
                'quantity'     => 0,
                'subtotal'     => 0,
                'status'       => 'pending',
            ]);

            Pickup::create([
                'order_id'      => $order->id,
                'jadwal_jemput' => $data['jadwal_jemput'],
                'status_jemput' => 'menunggu',
            ]);

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'user_id'    => Auth::id(),
                'status'     => 'menunggu_penjemputan',
                'keterangan' => 'Pesanan dibuat oleh pelanggan.',
                'waktu'      => now(),
            ]);

            return $order;
        });

        return redirect()->route('customer.dashboard')
            ->with('success', 'Pesanan ' . $order->kode_pesanan . ' berhasil dibuat. Admin akan menjemput cucianmu.');
    }
}