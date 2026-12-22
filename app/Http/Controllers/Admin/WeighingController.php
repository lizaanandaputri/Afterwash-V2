<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Transaction;
use App\Models\Weighing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WeighingController extends Controller
{
    public function index()
    {
        return view('admin.weighings', [
            'waiting' => Order::with(['user', 'details.service'])
                ->where('status_pesanan', 'dijemput')
                ->doesntHave('weighing')
                ->get(),
            'done' => Weighing::with('order.user')->latest()->take(10)->get(),
        ]);
    }

    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'berat_kg' => 'required|numeric|min:0.1|max:100',
            'catatan'  => 'nullable|string',
        ]);

        if ($order->status_pesanan !== 'dijemput' || $order->weighing()->exists()) {
            return back()->with('error', 'Pesanan ini tidak bisa ditimbang.');
        }

        $detail = $order->details()->first();
        if (! $detail) {
            return back()->with('error', 'Rincian layanan pesanan tidak ditemukan.');
        }

        DB::transaction(function () use ($data, $order, $detail) {
            $berat = round((float) $data['berat_kg'], 2);
            $subtotal = round($berat * (float) $detail->harga_satuan);
            $total = $subtotal + (float) $order->biaya_jemput;

            Weighing::create([
                'order_id'      => $order->id,
                'admin_id'      => auth()->id(),
                'berat_kg'      => $berat,
                'catatan'       => $data['catatan'] ?? null,
                'waktu_timbang' => now(),
            ]);

            $detail->update(['quantity' => $berat, 'subtotal' => $subtotal]);

            $trx = Transaction::create([
                'order_id'          => $order->id,
                'subtotal'          => $subtotal,
                'biaya_jemput'      => $order->biaya_jemput,
                'biaya_antar'       => 0,
                'diskon'            => 0,
                'total_harga'       => $total,
                'tanggal_transaksi' => now(),
            ]);

            Receipt::create([
                'transaction_id' => $trx->id,
                'nomor_struk'    => 'STR-' . now()->format('Ymd') . '-' . str_pad($trx->id, 4, '0', STR_PAD_LEFT),
                'tanggal_cetak'  => now(),
            ]);

            Payment::create([
                'transaction_id'  => $trx->id,
                'order_detail_id' => $detail->id,
                'payment_method'  => 'qris',
                'amount'          => $total,
                'payment_status'  => 'unpaid',
            ]);

            $order->update(['status_pesanan' => 'diterima_laundry']);
            $order->addHistory('diterima_laundry', "Pakaian ditimbang {$berat} kg. Menunggu pembayaran.");
        });

        return back()->with('success', 'Penimbangan tersimpan. Transaksi dan struk dibuat otomatis.');
    }
}