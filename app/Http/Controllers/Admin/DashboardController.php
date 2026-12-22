<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalCustomers' => User::where('role', 'customer')->count(),
            'waitingPickup'  => Order::where('status_pesanan', 'menunggu_penjemputan')->count(),
            'inProcess'      => Order::whereIn('status_pesanan', ['dijemput', 'diterima_laundry', 'diproses'])->count(),
            'doneThisMonth'  => Order::where('status_pesanan', 'selesai')
                ->whereMonth('updated_at', now()->month)
                ->whereYear('updated_at', now()->year)
                ->count(),
            'latestOrders'   => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}