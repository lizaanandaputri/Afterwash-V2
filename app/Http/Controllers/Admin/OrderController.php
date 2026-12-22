<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['user', 'details.service'])
            ->when($request->status, fn ($q, $s) => $q->where('status_pesanan', $s))
            ->latest()
            ->take(100)
            ->get();

        return view('admin.orders', ['orders' => $orders, 'status' => $request->status]);
    }

    public function show(Order $order)
    {
        $order->load([
            'user', 'address', 'details.service', 'pickup', 'weighing',
            'transaction.payments', 'statusHistories.user',
        ]);

        return view('admin.order-show', compact('order'));
    }

    public function cancel(Order $order)
    {
        if (! in_array($order->status_pesanan, ['menunggu_penjemputan', 'dijemput'])) {
            return back()->with('error', 'Pesanan ini sudah diproses dan tidak bisa dibatalkan.');
        }

        $order->update(['status_pesanan' => 'dibatalkan']);
        $order->addHistory('dibatalkan', 'Pesanan dibatalkan oleh admin.');

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}