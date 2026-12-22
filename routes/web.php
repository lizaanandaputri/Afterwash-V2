<?php
use App\Http\Controllers\Customer\HistoryController as CustomerHistoryController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\TrackingController as CustomerTrackingController;
use App\Http\Controllers\Admin\DeliveryController as AdminDeliveryController;
use App\Http\Controllers\Admin\ProcessController as AdminProcessController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PickupController as AdminPickupController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\WeighingController as AdminWeighingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Customer\AddressController as CustomerAddressController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect('/home') : redirect('/login');
});

Auth::routes();

// Setelah login, arahkan sesuai role
Route::get('/home', [HomeController::class, 'index'])->name('home');

// ===== AREA CUSTOMER =====
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        // Alamat
        Route::get('/alamat', [CustomerAddressController::class, 'index'])->name('address');
        Route::post('/alamat', [CustomerAddressController::class, 'store'])->name('address.store');
        Route::delete('/alamat/{address}', [CustomerAddressController::class, 'destroy'])->name('address.destroy');

        // Pesan laundry
        Route::get('/pesan', [CustomerOrderController::class, 'create'])->name('order');
        Route::post('/pesan', [CustomerOrderController::class, 'store'])->name('order.store');

                // Tracking
        Route::get('/tracking', [CustomerTrackingController::class, 'index'])->name('tracking');
        Route::get('/tracking/{order}', [CustomerTrackingController::class, 'show'])->name('tracking.show');

        // Pembayaran & struk
        Route::get('/pembayaran', [CustomerPaymentController::class, 'index'])->name('payment');
        Route::get('/pembayaran/{transaction}', [CustomerPaymentController::class, 'show'])->name('payment.show');

        // Riwayat & ulasan
        Route::get('/riwayat', [CustomerHistoryController::class, 'index'])->name('history');
        Route::post('/riwayat/{order}/ulasan', [CustomerHistoryController::class, 'review'])->name('history.review');

        // Profil
        Route::get('/profil', [CustomerProfileController::class, 'edit'])->name('profile');
        Route::put('/profil', [CustomerProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [CustomerProfileController::class, 'password'])->name('profile.password');
    });

// ===== AREA ADMIN =====
Route::middleware(['auth', 'role:admin,staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Kelola layanan laundry
        Route::get('/services', [AdminServiceController::class, 'index'])->name('services');
        Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
                // Pelanggan
        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers');

        // Pesanan
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

        // Penjemputan
        Route::get('/pickups', [AdminPickupController::class, 'index'])->name('pickups');
        Route::post('/pickups/{order}', [AdminPickupController::class, 'update'])->name('pickups.update');

        // Penimbangan
        Route::get('/weighings', [AdminWeighingController::class, 'index'])->name('weighings');
        Route::post('/weighings/{order}', [AdminWeighingController::class, 'store'])->name('weighings.store');

        // Transaksi & struk
        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions');
        Route::get('/transactions/{transaction}', [AdminTransactionController::class, 'show'])->name('transactions.show');
        Route::post('/transactions/{transaction}/pay', [AdminTransactionController::class, 'pay'])->name('transactions.pay');

                // Proses pencucian
        Route::get('/processes', [AdminProcessController::class, 'index'])->name('processes');
        Route::post('/processes/{order}/start', [AdminProcessController::class, 'start'])->name('processes.start');
        Route::post('/processes/{order}/advance', [AdminProcessController::class, 'advance'])->name('processes.advance');

        // Pengantaran
        Route::get('/deliveries', [AdminDeliveryController::class, 'index'])->name('deliveries');
        Route::post('/deliveries/{order}', [AdminDeliveryController::class, 'store'])->name('deliveries.store');
        Route::post('/deliveries/{order}/update', [AdminDeliveryController::class, 'update'])->name('deliveries.update');

        // Laporan
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
    });