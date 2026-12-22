<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['order', 'receipt', 'payments'])
            ->whereHas('order', fn ($q) => $q->where('user_id', Auth::id()))
            ->latest()
            ->get();

        return view('customer.payment', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        abort_unless($transaction->order->user_id === Auth::id(), 403);

        $transaction->load(['order.details.service', 'order.weighing', 'receipt', 'payments']);

        return view('customer.receipt', compact('transaction'));
    }
}