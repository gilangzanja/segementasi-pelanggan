@extends('layouts.app')

@section('title','Edit Tinta')

@section('content')
<div class="container">
    <h3>Edit Tinta Sablon</h3>
    <form action="{{ url('/tintas/' . $tinta->id) }}" method="post">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama/Kode Tinta</label>
            <input type="text" name="nama_tinta" class="form-control @error('nama_tinta') is-invalid @enderror"
                   value="{{ old('nama_tinta', $tinta->nama_tinta) }}" required />
            @error('nama_tinta')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Warna</label>
            <input type="text" name="warna" class="form-control @error('warna') is-invalid @enderror"
                   value="{{ old('warna', $tinta->warna) }}" required />
            @error('warna')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Stok (ml)</label>
            <input type="number" name="stok_ml" class="form-control @error('stok_ml') is-invalid @enderror"
                   value="{{ old('stok_ml', $tinta->stok_ml) }}" required min="0" />
            @error('stok_ml')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Untuk menambah stok, gunakan tombol Restock di halaman list</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Minimum Stok Alert (ml)</label>
            <input type="number" name="min_stok" class="form-control @error('min_stok') is-invalid @enderror"
                   value="{{ old('min_stok', $tinta->min_stok) }}" required min="0" />
            @error('min_stok')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Harga per ml (Rp)</label>
            <input type="number" step="0.01" name="harga_per_ml" class="form-control @error('harga_per_ml') is-invalid @enderror"
                   value="{{ old('harga_per_ml', $tinta->harga_per_ml) }}" required min="0" />
            @error('harga_per_ml')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan', $tinta->keterangan) }}</textarea>
            @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ url('/tintas') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
