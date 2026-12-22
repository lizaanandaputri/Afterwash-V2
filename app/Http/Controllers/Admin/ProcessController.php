<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaundryProcess;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcessController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'details.service', 'processes', 'transaction.payments'])
            ->whereIn('status_pesanan', ['diterima_laundry', 'diproses'])
            ->orderBy('updated_at')
            ->get();

        return view('admin.processes', compact('orders'));
    }

    public function start(Order $order)
    {
        if ($order->status_pesanan !== 'diterima_laundry') {
            return back()->with('error', 'Pesanan ini tidak bisa dimulai prosesnya.');
        }

        $payment = $order->transaction?->payments()->first();
        if (! $payment || $payment->payment_status !== 'paid') {
            return back()->with('error', 'Pembayaran belum lunas. Konfirmasi dulu di menu Transaksi.');
        }

        DB::transaction(function () use ($order) {
            foreach ($this->stagesFor($order) as $i => $tahap) {
                LaundryProcess::create([
                    'order_id'    => $order->id,
                    'petugas_id'  => auth()->id(),
                    'tahap'       => $tahap,
                    'waktu_mulai' => $i === 0 ? now() : null,
                ]);
            }

            $order->update(['status_pesanan' => 'diproses']);
            $order->addHistory('diproses', 'Proses laundry dimulai: penyortiran.');
        });

        return back()->with('success', 'Proses laundry dimulai.');
    }

    public function advance(Request $request, Order $order)
    {
        $request->validate(['catatan' => 'nullable|string|max:255']);

        if ($order->status_pesanan !== 'diproses') {
            return back()->with('error', 'Pesanan ini tidak sedang diproses.');
        }

        DB::transaction(function () use ($request, $order) {
            $current = $order->processes()->whereNull('waktu_selesai')->orderBy('id')->first();
            if (! $current) {
                return;
            }

            $current->update([
                'waktu_selesai' => now(),
                'petugas_id'    => auth()->id(),
                'catatan'       => $request->catatan,
            ]);

            $next = $order->processes()->whereNull('waktu_selesai')->orderBy('id')->first();

            if ($next) {
                $next->update(['waktu_mulai' => now()]);
                $order->addHistory('diproses', "Tahap {$current->tahap} selesai. Lanjut: {$next->tahap}.");
            } else {
                $order->update(['status_pesanan' => 'siap_diantar']);
                $order->addHistory('siap_diantar', 'Semua tahap selesai. Pesanan siap diantar.');
            }
        });

        return back()->with('success', 'Tahap diperbarui.');
    }

    // Tahap yang dijalankan. Penyetrikaan hanya untuk layanan yang namanya mengandung "setrika"/"strika".
    private function stagesFor(Order $order): array
    {
        $name = strtolower($order->details->first()?->service?->name ?? '');

        $stages = ['penyortiran', 'pencucian', 'pengeringan'];
        if (str_contains($name, 'setrika') || str_contains($name, 'strika')) {
            $stages[] = 'penyetrikaan';
        }

        return array_merge($stages, ['pelipatan', 'pengemasan']);
    }
}