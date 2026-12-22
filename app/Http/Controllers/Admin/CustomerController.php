<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        return view('admin.customers', [
            'customers' => User::where('role', 'customer')->withCount('orders')->latest()->get(),
        ]);
    }
}