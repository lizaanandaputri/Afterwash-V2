<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('customer.dashboard', [
            'totalOrders'  => $user->orders()->count(),
            'activeOrders' => $user->orders()
                ->whereNotIn('status_pesanan', ['selesai', 'dibatalkan'])->count(),
            'doneOrders'   => $user->orders()->where('status_pesanan', 'selesai')->count(),
            'latestOrders' => $user->orders()->latest()->take(5)->get(),
        ]);
    }
}