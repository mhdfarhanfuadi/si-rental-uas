@extends('layouts.admin')

@section('title', 'Input Sewa Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Input Sewa Baru</h2>
            <a href="{{ route('rentals.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                
                <form action="{{ route('rentals.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Pelanggan</label>
                        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                            <option value="">-- Cari Nama Pelanggan --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->nama }} (NIK: {{ $c->nik }})</option>
                            @endforeach
                        </select>
                        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Barang (Hanya yang Ready)</label>
                        <select name="item_id" class="form-select @error('item_id') is-invalid @enderror">
                            <option value="">-- Cari Alat Camping --</option>
                            @foreach($items as $i)
                                <option value="{{ $i->id }}">
                                    {{ $i->nama_barang }} - Rp {{ number_format($i->harga_sewa) }}/hari (Stok: {{ $i->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Pinjam</label>
                            <input type="date" name="tgl_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Rencana Kembali</label>
                            <input type="date" name="tgl_kembali" class="form-control" required>
                        </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-center mt-2">
                        <i class="bi bi-info-circle-fill me-2 fs-4"></i>
                        <div>
                            Total harga akan dihitung otomatis oleh sistem berdasarkan durasi hari pinjam.
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-3 fw-bold" style="background-color: #ff6b35; border:none;">
                            <i class="bi bi-cart-check-fill me-2"></i> PROSES TRANSAKSI
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection