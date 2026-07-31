@extends('layouts.app')

@section('title','Gudang - Daftar Stok')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manajemen Gudang</h3>
        <a href="{{ url('/gudang/create') }}" class="btn btn-primary">Tambah Stok</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Bahan</th>
                            <th>Warna</th>
                            <th>Ukuran</th>
                            <th>Kategori</th>
                            <th>Qty</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $it)
                        <tr>
                            <td>{{ $it->id }}</td>
                            <td>{{ $it->product_type }}</td>
                            <td>{{ $it->bahan ?? '-' }}</td>
                            <td>{{ $it->color }}</td>
                            <td>{{ $it->size }}</td>
                            <td>{{ $it->category }}</td>
                            <td>{{ $it->qty }}</td>
                            <td>
                                <a href="{{ url('/gudang/' . $it->id . '/edit') }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ url('/gudang/' . $it->id) }}" method="post" class="d-inline-block" onsubmit="return confirm('Hapus item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $items->links() }}</div>
        </div>
    </div>
</div>
@endsection
