@extends('layouts.app')

@section('title','Kelola Tinta Sablon')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Kelola Tinta Sablon</h3>
        <a href="{{ url('/tintas/create') }}" class="btn btn-primary">Tambah Tinta Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Tinta</th>
                            <th>Warna</th>
                            <th>Stok (ml)</th>
                            <th>Min. Stok (ml)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tintas as $tinta)
                        <tr class="{{ $tinta->isLowStock() ? 'table-warning' : '' }}">
                            <td>{{ $tinta->id }}</td>
                            <td>{{ $tinta->nama_tinta }}</td>
                            <td>{{ $tinta->warna }}</td>
                            <td>{{ number_format($tinta->stok_ml) }}</td>
                            <td>{{ number_format($tinta->min_stok) }}</td>
                            <td>
                                @if($tinta->isLowStock())
                                    <span class="badge bg-danger">Stok Menipis</span>
                                @else
                                    <span class="badge bg-success">Stok Aman</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ url('/tintas/' . $tinta->id . '/edit') }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#restockModal{{ $tinta->id }}">Restock</button>
                                <a href="{{ url('/tintas/' . $tinta->id . '/history') }}" class="btn btn-sm btn-outline-info">Riwayat</a>
                                <form action="{{ url('/tintas/' . $tinta->id) }}" method="post" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus tinta ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Restock Modal -->
                        <div class="modal fade" id="restockModal{{ $tinta->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ url('/tintas/' . $tinta->id . '/restock') }}" method="post">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Restock Tinta: {{ $tinta->nama_tinta }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Stok saat ini: <strong>{{ number_format($tinta->stok_ml) }} ml</strong></p>
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah Tambahan (ml)</label>
                                                <input type="number" name="jumlah_ml" class="form-control" required min="1">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Tambah Stok</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="7" class="text-center">Tidak ada data tinta</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $tintas->links() }}</div>
        </div>
    </div>
</div>
@endsection
