@extends('layouts.admin')

@section('title', 'Edit Data Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Edit Barang</h2>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                
                <form action="{{ route('items.update', $item->id) }}" method="POST">
                    @csrf 
                    @method('PUT') <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" 
                               value="{{ old('nama_barang', $item->nama_barang) }}">
                        
                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Merk / Brand</label>
                            <input type="text" name="merk" class="form-control" 
                                   value="{{ old('merk', $item->merk) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stok</label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" 
                                   value="{{ old('stok', $item->stok) }}">
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Harga Sewa (per 24 jam)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">Rp</span>
                            <input type="number" name="harga_sewa" class="form-control @error('harga_sewa') is-invalid @enderror" 
                                   value="{{ old('harga_sewa', $item->harga_sewa) }}">
                        </div>
                        @error('harga_sewa')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning py-3 fw-bold text-white">
                            <i class="bi bi-pencil-square me-2"></i> UPDATE DATA BARANG
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection