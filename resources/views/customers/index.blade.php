@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Data Pelanggan</h2>
            <p class="text-muted">Kelola data penyewa alat camping.</p>
        </div>
        <a href="{{ route('customers.create') }}" class="btn btn-primary" style="background-color: #ff6b35; border:none;">
            <i class="bi bi-person-plus-fill"></i> Tambah Pelanggan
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
                        <th>Identitas (NIK)</th>
                        <th>Nama Lengkap</th>
                        <th>Kontak / HP</th>
                        <th>Alamat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $index => $customer)
                    <tr>
                        <td class="p-3">{{ $index + 1 }}</td>
                        <td><span class="badge bg-secondary">{{ $customer->nik }}</span></td>
                        <td class="fw-bold">{{ $customer->nama }}</td>
                        <td>{{ $customer->no_hp }}</td>
                        <td class="small text-muted">{{ Str::limit($customer->alamat, 30) }}</td>
                        <td class="text-center">
                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pelanggan ini? Data transaksi terkait mungkin akan error!')">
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
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data pelanggan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection