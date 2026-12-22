<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'address', 'delivery', 'transaction.payments'])
            ->whereIn('status_pesanan', ['siap_diantar', 'dalam_pengantaran'])
            ->orderBy('updated_at')
            ->get();

        $done = Delivery::with('order.user')->where('status_antar', 'berhasil')->latest()->take(10)->get();

        return view('admin.deliveries', compact('orders', 'done'));
    }

    // Jadwalkan pengantaran + tentukan ongkos antar
    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'jadwal_antar' => 'required|date|after:now',
            'biaya_antar'  => 'required|numeric|min:0|max:1000000',
        ]);

        if ($order->status_pesanan !== 'siap_diantar') {
            return back()->with('error', 'Pesanan ini belum siap diantar.');
        }

        DB::transaction(function () use ($data, $order) {
            Delivery::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'admin_id'     => auth()->id(),
                    'address_id'   => $order->address_id,
                    'jadwal_antar' => $data['jadwal_antar'],
                    'status_antar' => 'ditugaskan',
                ]
            );

            $this->setFee($order, (float) $data['biaya_antar']);

            $order->addHistory(
                'siap_diantar',
                'Pengantaran dijadwalkan. Ongkos antar Rp ' . number_format($data['biaya_antar'], 0, ',', '.') . '.'
            );
        });

        return back()->with('success', 'Pengantaran dijadwalkan. Tagihan sudah diperbarui.');
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'aksi'          => 'required|in:berangkat,berhasil,gagal',
            'nama_penerima' => 'nullable|string|max:100',
        ]);

        $delivery = $order->delivery;
        if (! $delivery) {
            return back()->with('error', 'Jadwalkan pengantaran dulu.');
        }

        if ($request->aksi === 'berangkat') {
            if ($order->status_pesanan !== 'siap_diantar') {
                return back()->with('error', 'Pesanan tidak bisa diberangkatkan.');
            }
            $delivery->update(['status_antar' => 'dalam_perjalanan', 'admin_id' => auth()->id()]);
            $order->update(['status_pesanan' => 'dalam_pengantaran']);
            $order->addHistory('dalam_pengantaran', 'Pesanan sedang diantar ke alamat pelanggan.');

            return back()->with('success', 'Status: dalam pengantaran.');
        }

        if ($order->status_pesanan !== 'dalam_pengantaran') {
            return back()->with('error', 'Pesanan tidak sedang diantar.');
        }

        if ($request->aksi === 'gagal') {
            $delivery->update(['status_antar' => 'gagal']);
            $order->update(['status_pesanan' => 'siap_diantar']);
            $order->addHistory('siap_diantar', 'Pengantaran gagal, akan dijadwalkan ulang.');

            return back()->with('success', 'Pengantaran ditandai gagal. Silakan jadwalkan ulang.');
        }

        // berhasil
        $payment = $order->transaction?->payments()->first();
        if (! $payment || $payment->payment_status !== 'paid') {
            return back()->with('error', 'Pembayaran belum lunas (termasuk ongkos antar). Konfirmasi dulu di menu Transaksi.');
        }
        if (! $request->filled('nama_penerima')) {
            return back()->with('error', 'Isi nama penerima.');
        }

        $delivery->update([
            'status_antar'     => 'berhasil',
            'nama_penerima'    => $request->nama_penerima,
            'tanggal_diterima' => now(),
        ]);
        $order->update(['status_pesanan' => 'selesai']);
        $order->addHistory('selesai', 'Pesanan diterima oleh ' . $request->nama_penerima . '.');

        return back()->with('success', 'Pesanan selesai.');
    }

    // Perbarui ongkos antar di transaksi dan tagihan pembayaran
    private function setFee(Order $order, float $fee): void
    {
        $trx = $order->transaction;
        if (! $trx) {
            return;
        }

        $trx->biaya_antar = $fee;
        $trx->total_harga = $trx->subtotal + $trx->biaya_jemput + $trx->biaya_antar - $trx->diskon;
        $trx->save();

        $payment = $trx->payments()->first();
        if ($payment) {
            $wasPaid = $payment->payment_status === 'paid';
            $increased = $trx->total_harga > (float) $payment->amount;

            $payment->amount = $trx->total_harga;
            if ($wasPaid && $increased) {
                $payment->payment_status = 'partial';
            }
            $payment->save();
        }
    }
}