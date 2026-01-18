@extends('layouts.admin')

@section('title', 'Dashboard - SI RENTAL')

@push('styles')
<style>
    /* CSS Khusus Dashboard */
    .card-stat {
        border: none; border-radius: 15px; color: white;
        position: relative; overflow: hidden; transition: 0.3s;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .card-stat:hover { transform: translateY(-5px); }
    .card-stat h3 { font-size: 2.5rem; font-weight: 700; margin: 0; }
    .card-stat .icon-bg {
        position: absolute; right: -10px; bottom: -10px;
        font-size: 5rem; opacity: 0.2; transform: rotate(-15deg);
    }
    .bg-gradient-orange { background: linear-gradient(45deg, #ff6b35, #ff9f43); }
    .bg-gradient-blue { background: linear-gradient(45deg, #2e86de, #54a0ff); }
    .bg-gradient-green { background: linear-gradient(45deg, #10ac84, #1dd1a1); }
    .bg-gradient-purple { background: linear-gradient(45deg, #5f27cd, #9b59b6); }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Dashboard Overview</h2>
            <p class="text-muted">Halo, {{ Auth::user()->name }}! Berikut ringkasan hari ini.</p>
        </div>
        <div class="text-end text-muted d-none d-md-block">
            <i class="bi bi-calendar-event me-1"></i> {{ date('d F Y') }}
        </div>
    </div>

    <div class="row g-4 mb-5">
        
        <div class="col-md-3">
            <div class="card-stat bg-gradient-blue p-4">
                <p>Jenis Barang</p>
                <h3>{{ $total_barang }}</h3>
                <i class="bi bi-box-seam icon-bg"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat bg-gradient-green p-4">
                <p>Pelanggan</p>
                <h3>{{ $total_pelanggan }}</h3>
                <i class="bi bi-people icon-bg"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat bg-gradient-orange p-4">
                <p>Sedang Dipinjam</p>
                <h3>{{ $sedang_dipinjam }}</h3>
                <i class="bi bi-campground icon-bg"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat bg-gradient-purple p-4">
                <p>Omzet Bulan Ini</p>
                <h3>Rp {{ number_format($pendapatan, 0, ',', '.') }}</h3> 
                <span class="small opacity-75" style="font-size: 0.8rem">Total Pemasukan Sewa</span>
                <i class="bi bi-cash-stack icon-bg"></i>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold">5 Transaksi Terakhir</h5>
                <a href="{{ route('rentals.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Pelanggan</th>
                            <th>Barang</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latest_rentals as $rental)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $rental->customer->nama }}</div>
                                <small class="text-muted">{{ $rental->customer->no_hp }}</small>
                            </td>
                            <td>{{ $rental->item->nama_barang }}</td>
                            <td>{{ date('d M Y', strtotime($rental->tgl_pinjam)) }}</td>
                            <td>
                                @if($rental->status == 'Dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td class="fw-bold">Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada transaksi masuk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection