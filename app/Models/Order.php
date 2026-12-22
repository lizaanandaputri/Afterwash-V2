<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_pesan' => 'datetime',
            'jadwal_jemput' => 'datetime',
        ];
    }

    // Teks status yang enak dibaca, dipakai di Blade: $order->status_label
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_pesanan) {
            'menunggu_penjemputan' => 'Menunggu Penjemputan',
            'dijemput'             => 'Sedang Dijemput',
            'diterima_laundry'     => 'Diterima Laundry',
            'diproses'             => 'Sedang Diproses',
            'siap_diantar'         => 'Siap Diantar',
            'dalam_pengantaran'    => 'Dalam Pengantaran',
            'selesai'              => 'Selesai',
            'dibatalkan'           => 'Dibatalkan',
            default                => (string) $this->status_pesanan,
        };
    }

    // Warna badge Bootstrap, dipakai di Blade: $order->status_color
    public function getStatusColorAttribute(): string
    {
        return match ($this->status_pesanan) {
            'selesai'              => 'success',
            'dibatalkan'           => 'danger',
            'menunggu_penjemputan' => 'warning',
            default                => 'primary',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function pickup(): HasOne
    {
        return $this->hasOne(Pickup::class);
    }

    public function weighing(): HasOne
    {
        return $this->hasOne(Weighing::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function processes(): HasMany
    {
        return $this->hasMany(LaundryProcess::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);

    }

    public function addHistory(string $status, ?string $keterangan = null): void
    {
        $this->statusHistories()->create([
            'user_id'    => auth()->id(),
            'status'     => $status,
            'keterangan' => $keterangan,
            'waktu'      => now(),
        ]);
    }
}