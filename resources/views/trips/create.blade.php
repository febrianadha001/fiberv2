@extends('layouts.app')

@section('title', 'Tambah Data Trip')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('trips.index') }}">Data Trip</a></li>
<li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle me-2 text-primary"></i>Form Tambah Data Trip
            </div>
            <div class="card-body">
                <form action="{{ route('trips.store') }}" method="POST" id="tripForm">
                    @csrf

                    <div class="row g-3">
                        <!-- Tanggal -->
                        <div class="col-12 col-md-4">
                            <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                                id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kendaraan -->
                        <div class="col-12 col-md-4">
                            <label for="kendaraan" class="form-label">No. Kendaraan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kendaraan') is-invalid @enderror"
                                id="kendaraan" name="kendaraan" value="{{ old('kendaraan') }}"
                                placeholder="contoh: B 1234 ABC" required>
                            @error('kendaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kapasitas Tonase -->
                        <div class="col-12 col-md-4">
                            <label for="kapasitas_tonase" class="form-label">Kapasitas Tonase <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control @error('kapasitas_tonase') is-invalid @enderror"
                                    id="kapasitas_tonase" name="kapasitas_tonase" value="{{ old('kapasitas_tonase') }}"
                                    placeholder="0.00" required>
                                <span class="input-group-text">Ton</span>
                            </div>
                            @error('kapasitas_tonase')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Harga Beli -->
                        <div class="col-12 col-md-4">
                            <label for="harga_beli" class="form-label">Harga Beli <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" step="1" class="form-control @error('harga_beli') is-invalid @enderror"
                                    id="harga_beli" name="harga_beli" value="{{ old('harga_beli') }}"
                                    placeholder="0" required>
                            </div>
                            @error('harga_beli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Harga Jual -->
                        <div class="col-12 col-md-4">
                            <label for="harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" step="1" class="form-control @error('harga_jual') is-invalid @enderror"
                                    id="harga_jual" name="harga_jual" value="{{ old('harga_jual') }}"
                                    placeholder="0" required>
                            </div>
                            @error('harga_jual')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Transport Amprah -->
                        <div class="col-12 col-md-4">
                            <label for="transport_amprah" class="form-label">Transport (Amprah) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" step="1" class="form-control @error('transport_amprah') is-invalid @enderror"
                                    id="transport_amprah" name="transport_amprah" value="{{ old('transport_amprah') }}"
                                    placeholder="0" required>
                            </div>
                            @error('transport_amprah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Uang Jalan -->
                        <div class="col-12 col-md-4">
                            <label for="uang_jalan" class="form-label">Uang Jalan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" step="1" class="form-control @error('uang_jalan') is-invalid @enderror"
                                    id="uang_jalan" name="uang_jalan" value="{{ old('uang_jalan') }}"
                                    placeholder="0" required>
                            </div>
                            @error('uang_jalan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Keterangan -->
                        <div class="col-12 col-md-8">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                                id="keterangan" name="keterangan" value="{{ old('keterangan') }}"
                                placeholder="Opsional">
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Calculated Fields Preview -->
                    <div class="mt-4">
                        <div class="card bg-light border-0">
                            <div class="card-body py-3">
                                <h6 class="fw-600 mb-3 text-muted" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px;">
                                    <i class="fas fa-calculator me-1"></i> Perhitungan Otomatis
                                </h6>
                                <div class="row g-2">
                                    <div class="col-6 col-md-3">
                                        <label class="form-label text-muted" style="font-size:.75rem;">Modal</label>
                                        <input type="text" class="form-control form-control-sm field-calculated"
                                            id="preview_modal" readonly placeholder="Rp 0">
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label text-muted" style="font-size:.75rem;">Hasil</label>
                                        <input type="text" class="form-control form-control-sm field-calculated"
                                            id="preview_hasil" readonly placeholder="Rp 0">
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label text-muted" style="font-size:.75rem;">Sisa Pembayaran UJ</label>
                                        <input type="text" class="form-control form-control-sm field-calculated"
                                            id="preview_sisa" readonly placeholder="Rp 0">
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label text-muted" style="font-size:.75rem;">Profit</label>
                                        <input type="text" class="form-control form-control-sm field-calculated"
                                            id="preview_profit" readonly placeholder="Rp 0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Data
                        </button>
                        <a href="{{ route('trips.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function formatRupiah(val) {
    if (isNaN(val)) return 'Rp 0';
    return 'Rp ' + Math.round(val).toLocaleString('id-ID');
}

function calculate() {
    const tonase = parseFloat($('#kapasitas_tonase').val()) || 0;
    const hargaBeli = parseFloat($('#harga_beli').val()) || 0;
    const hargaJual = parseFloat($('#harga_jual').val()) || 0;
    const transport = parseFloat($('#transport_amprah').val()) || 0;
    const uangJalan = parseFloat($('#uang_jalan').val()) || 0;

    if (tonase === 0 && hargaBeli === 0) return;

    $.post('{{ route("trips.calculate") }}', {
        kapasitas_tonase: tonase,
        harga_beli: hargaBeli,
        harga_jual: hargaJual,
        transport_amprah: transport,
        uang_jalan: uangJalan,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function(res) {
        $('#preview_modal').val(formatRupiah(res.modal));
        $('#preview_hasil').val(formatRupiah(res.hasil));
        $('#preview_sisa').val(formatRupiah(res.sisa_pembayaran_uang_jalan));
        const profitEl = $('#preview_profit');
        profitEl.val(formatRupiah(res.profit));
        profitEl.removeClass('text-success text-danger');
        profitEl.addClass(res.profit >= 0 ? 'text-success' : 'text-danger');
    });
}

$('#kapasitas_tonase, #harga_beli, #harga_jual, #transport_amprah, #uang_jalan').on('input', function() {
    calculate();
});
</script>
@endpush
