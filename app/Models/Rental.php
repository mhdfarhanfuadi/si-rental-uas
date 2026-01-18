<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'item_id',
        'tgl_pinjam',
        'tgl_kembali',
        'total_bayar',
        'status' // 'Dipinjam', 'Selesai'
    ];

    // Relasi ke User (Admin)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Pelanggan
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relasi ke Barang
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}