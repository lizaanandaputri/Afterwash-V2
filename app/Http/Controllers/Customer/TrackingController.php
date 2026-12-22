<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with(['details.service', 'statusHistories', 'processes'])
            ->whereNotIn('status_pesanan', ['selesai', 'dibatalkan'])
            ->latest()
            ->get();

        return view('customer.tracking', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load(['details.service', 'statusHistories', 'processes', 'delivery', 'weighing']);

        return view('customer.tracking-show', compact('order'));
    }
}