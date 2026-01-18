<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Customer;
use App\Models\Rental;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Total Jenis Barang
        $total_barang = Item::count();

        // 2. Hitung Total Pelanggan
        $total_pelanggan = Customer::count();

        // 3. Hitung Transaksi yang Masih 'Dipinjam'
        $sedang_dipinjam = Rental::where('status', 'Dipinjam')->count();

        // 4. Hitung Pendapatan Bulan Ini (Omzet)
        $bulan_ini = Carbon::now()->month;
        $tahun_ini = Carbon::now()->year;
        
        $pendapatan = Rental::whereMonth('tgl_pinjam', $bulan_ini)
                            ->whereYear('tgl_pinjam', $tahun_ini)
                            ->sum('total_bayar');

        // 5. Ambil 5 Transaksi Terakhir untuk Tabel
        $latest_rentals = Rental::with(['customer', 'item'])
                                ->latest()
                                ->limit(5)
                                ->get();

        return view('dashboard', compact(
            'total_barang', 
            'total_pelanggan', 
            'sedang_dipinjam', 
            'pendapatan', 
            'latest_rentals'
        ));
    }
}