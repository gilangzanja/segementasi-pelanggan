<div class="tinta-item border rounded p-3 mb-3" data-index="{{ $index }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>Tinta #<span class="tinta-number">{{ $index + 1 }}</span></strong>
        <button type="button" class="btn btn-sm btn-danger remove-tinta-btn" onclick="hapusTinta(this)" style="{{ $index == 0 ? 'display: none;' : '' }}">
            <i class="fas fa-trash"></i> Hapus
        </button>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Pilih Tinta Sablon</label>
            <select class="form-select tinta-select" name="tintas[{{ $index }}][tinta_id]" onchange="updateStokTinta(this)">
                <option value="">Tidak Menggunakan Tinta</option>
                @foreach ($tintas as $tinta)
                    <option value="{{ $tinta->id }}"
                        data-stok="{{ $tinta->stok_ml }}"
                        data-nama="{{ $tinta->nama_tinta }}"
                        data-warna="{{ $tinta->warna }}">
                        {{ $tinta->nama_tinta }} - {{ $tinta->warna }} (Stok: {{ number_format($tinta->stok_ml) }} ml)
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Jumlah Tinta Dipakai (ml)</label>
            <input type="number" class="form-control ml-input" name="tintas[{{ $index }}][ml_used]"
                   min="1" placeholder="Masukkan jumlah ml">
            <small class="text-muted">Stok tersedia: <span class="available-tinta-stock">-</span> ml</small>
        </div>
    </div>
</div>
