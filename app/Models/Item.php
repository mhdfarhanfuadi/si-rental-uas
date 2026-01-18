<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // KITA HARUS DAFTARKAN KOLOM APA SAJA YANG BOLEH DIISI
    protected $fillable = [
        'nama_barang',
        'merk',
        'stok',
        'harga_sewa'
    ];
}