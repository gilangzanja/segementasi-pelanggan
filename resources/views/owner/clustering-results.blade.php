@extends('layouts.app')

@section('title', 'Detail Hasil Clustering - Owner')

@section('css')
<style>
    .chart-section {
        transition: opacity 0.3s ease-in-out;
    }
    .chart-section.hidden {
        display: none;
        opacity: 0;
    }
    .chart-section.visible {
        display: block;
        opacity: 1;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0">
                <i class="fas fa-chart-pie"></i> Detail Hasil Clustering
            </h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ url('/owner/clustering') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <strong>Analisis:</strong> {{ $cluster->name }} |
                <strong>Tanggal:</strong> {{ optional($cluster->analysis_date)->format('d M Y H:i') ?? 'N/A' }} |
                <strong>K Value:</strong> {{ $cluster->k_value }}
            </div>
        </div>
    </div>

    <!-- Statistics (per cluster) -->
    <div class="row mb-4">
        @php
            $params = is_string($cluster->params) ? json_decode($cluster->params, true) : ($cluster->params ?? []);
            $defaultFeatures = ['recency','frequency','spending'];
        @endphp
        @for ($i = 1; $i <= $cluster->k_value; $i++)
            @php
                $label = $statistics[$i]['label'] ?? null;
                $count = $statistics[$i]['count'] ?? 0;
                $features = $params['features'] ?? $defaultFeatures;
                $statsForI = $statistics[$i] ?? [];
            @endphp
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            Kelompok {{ $i }}
                            @if($label)
                                <span class="badge bg-info">{{ $label }}</span>
                            @endif
                        </h5>
                        <hr>
                        <p class="mb-2"><strong>Jumlah Pelanggan:</strong><br>
                            <span class="badge bg-primary" style="font-size: 14px;">{{ $count }}</span>
                        </p>
                        @foreach($features as $f)
                            @php
                                $key = "avg_{$f}";
                                $val = $statsForI[$key] ?? ($statsForI['averages'][$f] ?? null);
                            @endphp
                            <p class="mb-2"><strong>Rata-rata {{ ucfirst($f) }}:</strong><br>
                                @if(is_null($val))
                                    -
                                @else
                                    @if(in_array($f, ['spending']) || Str::contains($f, 'spend'))
                                        Rp {{ number_format($val, 0, ',', '.') }}
                                    @elseif($f === 'recency')
                                        {{ number_format($val, 2) }} hari
                                    @elseif($f === 'frequency')
                                        {{ number_format($val, 2) }} transaksi
                                    @else
                                        {{ is_numeric($val) ? number_format($val, 2) : $val }}
                                    @endif
                                @endif
                            </p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endfor
    </div>

    <!-- Product Type Distribution per Cluster -->
    @if(!empty($productTypes))
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-box"></i> Distribusi Produk per Kelompok
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @for ($i = 1; $i <= $cluster->k_value; $i++)
                            <div class="col-md-4 mb-3">
                                <h6>Kelompok {{ $i }}</h6>
                                @if(!empty($productTypes[$i]))
                                    <ul class="list-unstyled">
                                        @foreach($productTypes[$i] as $type => $percentage)
                                            <li class="mb-2">
                                                <strong>{{ $type }}:</strong>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%;">
                                                        {{ number_format($percentage, 1) }}%
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted small">Tidak ada data produk</p>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Cluster Members Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-table"></i> Daftar Pelanggan per Kelompok
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Pelanggan</th>
                                    <th width="10%">Cluster</th>
                                    <th width="12%">Frekuensi</th>
                                    <th width="15%">Total Spending</th>
                                    <th width="12%">Last Order</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($membersMetrics as $key => $metric)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <strong>{{ $metric['name'] ?? '-' }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">Kelompok {{ $metric['cluster'] ?? '-' }}</span>
                                            @if(!empty($statistics[$metric['cluster']]['label']))
                                                <br><small class="text-muted">{{ $statistics[$metric['cluster']]['label'] }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $metric['frequency'] ?? 0 }} transaksi
                                        </td>
                                        <td>
                                            Rp {{ number_format($metric['total_spent'] ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            {{ $metric['last_order'] ? \Carbon\Carbon::parse($metric['last_order'])->format('d M Y') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            Tidak ada data pelanggan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
