<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        return view('admin.transactions', [
            'transactions' => Transaction::with(['order.user', 'payments', 'receipt'])->latest()->get(),
        ]);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['order.user', 'order.address', 'order.details.service', 'order.weighing', 'receipt', 'payments']);

        return view('admin.transaction-show', compact('transaction'));
    }

    public function pay(Transaction $transaction)
    {
        $payment = $transaction->payments()->first();

        if (! $payment || $payment->payment_status === 'paid') {
            return back()->with('error', 'Pembayaran sudah lunas atau tidak ditemukan.');
        }

        $payment->update(['payment_status' => 'paid', 'paid_at' => now()]);
        $transaction->order->addHistory($transaction->order->status_pesanan, 'Pembayaran QRIS dikonfirmasi admin.');

        return back()->with('success', 'Pembayaran dikonfirmasi lunas.');
    }
}