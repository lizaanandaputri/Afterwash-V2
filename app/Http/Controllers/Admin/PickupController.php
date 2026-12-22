<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Pickup;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'address', 'pickup'])
            ->where('status_pesanan', 'menunggu_penjemputan')
            ->orderBy('jadwal_jemput')
            ->get();

        return view('admin.pickups', compact('orders'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate(['aksi' => 'required|in:berangkat,berhasil,gagal']);

        abort_unless($order->status_pesanan === 'menunggu_penjemputan', 403);

        $pickup = $order->pickup ?? Pickup::create([
            'order_id'      => $order->id,
            'jadwal_jemput' => $order->jadwal_jemput,
        ]);

        if ($request->aksi === 'berangkat') {
            $pickup->update(['status_jemput' => 'dalam_perjalanan', 'admin_id' => auth()->id()]);
            $order->addHistory('menunggu_penjemputan', 'Admin menuju lokasi penjemputan.');
            return back()->with('success', 'Status: dalam perjalanan menjemput.');
        }

        if ($request->aksi === 'gagal') {
            $pickup->update(['status_jemput' => 'gagal', 'admin_id' => auth()->id()]);
            $order->addHistory('menunggu_penjemputan', 'Penjemputan gagal, akan dijadwalkan ulang.');
            return back()->with('success', 'Penjemputan ditandai gagal. Pesanan tetap di daftar.');
        }

        // berhasil
        $pickup->update([
            'status_jemput'   => 'berhasil',
            'admin_id'        => auth()->id(),
            'tanggal_diambil' => now(),
        ]);
        $order->update(['status_pesanan' => 'dijemput']);
        $order->addHistory('dijemput', 'Pakaian berhasil dijemput.');

        return back()->with('success', 'Pakaian dijemput. Lanjut ke menu Penimbangan.');
    }
}