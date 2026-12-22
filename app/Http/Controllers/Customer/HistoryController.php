<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with(['details.service', 'transaction.payments', 'review'])
            ->latest()
            ->get();

        return view('customer.history', compact('orders'));
    }

    public function review(Request $request, Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $data = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        if ($order->status_pesanan !== 'selesai') {
            return back()->with('error', 'Ulasan hanya bisa diberikan setelah pesanan selesai.');
        }
        if ($order->review()->exists()) {
            return back()->with('error', 'Pesanan ini sudah diulas.');
        }

        Review::create([
            'order_id'       => $order->id,
            'user_id'        => Auth::id(),
            'rating'         => $data['rating'],
            'komentar'       => $data['komentar'] ?? null,
            'tanggal_ulasan' => now(),
        ]);

        return back()->with('success', 'Terima kasih atas ulasanmu!');
    }
}