<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Weighing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = min(12, max(1, (int) ($request->bulan ?: now()->month)));
        $year  = min(2100, max(2020, (int) ($request->tahun ?: now()->year)));

        $revenue = Payment::where('payment_status', 'paid')
            ->whereMonth('paid_at', $month)->whereYear('paid_at', $year)
            ->sum('amount');

        $transactions = Transaction::with(['order.user', 'receipt', 'payments'])
            ->whereHas('payments', fn ($q) => $q->where('payment_status', 'paid')
                ->whereMonth('paid_at', $month)->whereYear('paid_at', $year))
            ->latest()->get();

        $byStatus = Order::whereMonth('tanggal_pesan', $month)->whereYear('tanggal_pesan', $year)
            ->selectRaw('status_pesanan, count(*) as total')
            ->groupBy('status_pesanan')->pluck('total', 'status_pesanan');

        $totalKg = Weighing::whereMonth('waktu_timbang', $month)->whereYear('waktu_timbang', $year)->sum('berat_kg');

        $byService = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->join('services', 'services.id', '=', 'order_details.service_id')
            ->whereMonth('orders.tanggal_pesan', $month)->whereYear('orders.tanggal_pesan', $year)
            ->where('orders.status_pesanan', '!=', 'dibatalkan')
            ->groupBy('services.name')
            ->selectRaw('services.name, count(*) as jumlah, sum(order_details.quantity) as kg, sum(order_details.subtotal) as omzet')
            ->get();

        return view('admin.reports', [
            'month' => $month, 'year' => $year,
            'revenue' => $revenue, 'transactions' => $transactions,
            'byStatus' => $byStatus, 'totalOrders' => $byStatus->sum(),
            'totalKg' => $totalKg, 'byService' => $byService,
        ]);
    }
}