@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Data Transaksi</h2>
            <p class="text-muted">Riwayat peminjaman dan pengembalian.</p>
        </div>
        <a href="{{ route('rentals.create') }}" class="btn btn-primary" style="background-color: #ff6b35; border:none;">
            <i class="bi bi-plus-lg"></i> Sewa Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0 overflow-hidden">
            <table class="table table-hover mb-0" style="vertical-align: middle;">
                <thead class="table-light">
                    <tr>
                        <th class="p-3">No</th>
                        <th>Pelanggan</th>
                        <th>Barang</th>
                        <th>Tgl Pinjam</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $index => $rental)
                    <tr>
                        <td class="p-3">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ $rental->customer->nama }}</div>
                            <small class="text-muted">{{ $rental->customer->no_hp }}</small>
                        </td>
                        <td>{{ $rental->item->nama_barang }}</td>
                        <td>
                            {{ date('d M Y', strtotime($rental->tgl_pinjam)) }}
                            <br>
                            <small class="text-muted">s/d {{ date('d M', strtotime($rental->tgl_kembali)) }}</small>
                        </td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($rental->status == 'Dipinjam')
                                <span class="badge bg-warning text-dark px-3">Dipinjam</span>
                            @else
                                <span class="badge bg-success px-3">Selesai</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($rental->status == 'Dipinjam')
                                <form action="{{ route('rentals.update', $rental->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Barang sudah dikembalikan? Stok akan bertambah.')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-primary" title="Proses Kembali">
                                        <i class="bi bi-box-arrow-in-down-left"></i> Kembalikan
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>Selesai</button>
                            @endif

                            <form action="{{ route('rentals.destroy', $rental->id) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus history ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection