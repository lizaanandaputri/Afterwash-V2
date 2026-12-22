<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services', [
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        try {
            $service->delete();
        } catch (QueryException $e) {
            // Layanan yang sudah pernah dipesan tidak boleh dihapus (restrictOnDelete)
            return back()->with('error', 'Layanan tidak bisa dihapus karena sudah dipakai di pesanan.');
        }

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'           => 'required|string|max:255',
            'unit'           => 'required|string|max:20',
            'price'          => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1|max:30',
            'description'    => 'nullable|string',
        ]);
    }
}