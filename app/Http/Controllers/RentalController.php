<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Item;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon; // Library untuk hitung tanggal

class RentalController extends Controller
{
    // Menampilkan Riwayat Transaksi
    public function index()
    {
        // Ambil data rental + nama pelanggan + nama barang
        $rentals = Rental::with(['customer', 'item'])->latest()->get();
        return view('rentals.index', compact('rentals'));
    }

    // Form Sewa Baru
    public function create()
    {
        $customers = Customer::all();
        // Hanya ambil barang yang stoknya ADA (> 0)
        $items = Item::where('stok', '>', 0)->get(); 
        return view('rentals.create', compact('customers', 'items'));
    }

    // Proses Simpan Transaksi
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'customer_id' => 'required',
            'item_id' => 'required',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        // 2. Ambil Data Barang untuk tahu Harga
        $item = Item::findOrFail($request->item_id);

        // 3. Cek Stok lagi biar aman
        if($item->stok < 1) {
            return back()->withErrors(['msg' => 'Stok barang habis!']);
        }

        // 4. Hitung Durasi Sewa (Hari)
        $tgl_pinjam = Carbon::parse($request->tgl_pinjam);
        $tgl_kembali = Carbon::parse($request->tgl_kembali);
        $durasi = $tgl_pinjam->diffInDays($tgl_kembali);

        // Jika sewa 0 hari (balik hari sama), dihitung minimal 1 hari
        if ($durasi == 0) $durasi = 1;

        // 5. Hitung Total Bayar
        $total_bayar = $item->harga_sewa * $durasi;

        // 6. Simpan Transaksi
        Rental::create([
            'user_id' => auth()->id(), // Admin yang login
            'customer_id' => $request->customer_id,
            'item_id' => $request->item_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'total_bayar' => $total_bayar,
            'status' => 'Dipinjam'
        ]);

        // 7. POTONG STOK BARANG OTOMATIS
        $item->decrement('stok');

        return redirect()->route('rentals.index')->with('success', 'Transaksi berhasil! Stok barang berkurang.');
    }

    // Proses Pengembalian Barang (Selesai)
    public function update(Request $request, Rental $rental)
    {
        // Ubah status jadi Selesai
        $rental->update(['status' => 'Selesai']);

        // KEMBALIKAN STOK BARANG OTOMATIS
        $rental->item->increment('stok');

        return redirect()->route('rentals.index')->with('success', 'Barang telah dikembalikan. Stok bertambah.');
    }

    // Hapus Data Transaksi (Opsional)
    public function destroy(Rental $rental)
    {
        $rental->delete();
        return redirect()->route('rentals.index')->with('success', 'Riwayat transaksi dihapus.');
    }
}