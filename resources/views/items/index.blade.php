@extends('layouts.admin') {{-- Memanggil file Induk --}}

@section('title', 'Data Barang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Data Barang</h2>
            <p class="text-muted">Kelola inventaris camping.</p>
        </div>
        <a href="{{ route('items.create') }}" class="btn btn-primary" style="background-color: #ff6b35; border:none;">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0 overflow-hidden">
            <table class="table table-hover mb-0" style="vertical-align: middle;">
                <thead class="table-light">
                    <tr>
                        <th class="p-3">No</th>
                        <th>Nama Barang</th>
                        <th>Harga Sewa</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                    <tr>
                        <td class="p-3">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ $item->nama_barang }}</div>
                            <small class="text-muted">{{ $item->merk ?? '-' }}</small>
                        </td>
                        <td class="text-primary fw-bold">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                        
                        <td class="text-center">
                            @if($item->stok > 0)
                                <span class="badge bg-success bg-opacity-10 text-success px-3">Tersedia ({{ $item->stok }})</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3">Habis</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus barang ini?')">
                                @csrf
                                @method('DELETE') <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection