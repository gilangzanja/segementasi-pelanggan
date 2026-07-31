@extends('layouts.app')

@section('title','Riwayat Pemakaian Tinta')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Riwayat Pemakaian: {{ $tinta->nama_tinta }} ({{ $tinta->warna }})</h3>
        <a href="{{ url('/tintas') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Stok Saat Ini:</strong><br>
                    <span class="h4">{{ number_format($tinta->stok_ml) }} ml</span>
                </div>
                <div class="col-md-3">
                    <strong>Min. Stok:</strong><br>
                    <span class="h4">{{ number_format($tinta->min_stok) }} ml</span>
                </div>
                <div class="col-md-3">
                    <strong>Harga/ml:</strong><br>
                    <span class="h4">Rp {{ number_format($tinta->harga_per_ml, 2) }}</span>
                </div>
                <div class="col-md-3">
                    <strong>Status:</strong><br>
                    @if($tinta->isLowStock())
                        <span class="badge bg-danger fs-6">Stok Menipis</span>
                    @else
                        <span class="badge bg-success fs-6">Stok Aman</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5>Riwayat Pemakaian</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Order ID</th>
                            <th>Pelanggan</th>
                            <th>ML Dipakai</th>
                            <th>Harga/ml</th>
                            <th>Total Harga</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usages as $usage)
                        <tr>
                            <td>{{ $usage->created_at->format('d/m/Y H:i') }}</td>
                            <td>#{{ $usage->order_id }}</td>
                            <td>{{ $usage->order->customer->name ?? '-' }}</td>
                            <td>{{ number_format($usage->ml_used) }} ml</td>
                            <td>Rp {{ number_format($usage->harga_per_ml, 2) }}</td>
                            <td>Rp {{ number_format($usage->total_harga, 2) }}</td>
                            <td>{{ $usage->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center">Belum ada riwayat pemakaian</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $usages->links() }}</div>
        </div>
    </div>
</div>
@endsection
