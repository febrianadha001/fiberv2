@extends('layouts.app')

@section('title', 'Data Trip')

@section('breadcrumb')
<li class="breadcrumb-item active">Data Trip</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span><i class="fas fa-truck me-2 text-primary"></i>Daftar Data Trip</span>
        <a href="{{ route('trips.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Trip
        </a>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="row g-2 mb-3">
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Filter Tanggal Awal</label>
                <input type="date" id="filter_tanggal_awal" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Filter Tanggal Akhir</label>
                <input type="date" id="filter_tanggal_akhir" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label">Filter Bulan</label>
                <select id="filter_bulan" class="form-select form-select-sm">
                    <option value="">Semua Bulan</option>
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $bulan)
                        <option value="{{ $i + 1 }}">{{ $bulan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label">Filter Tahun</label>
                <select id="filter_tahun" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex align-items-end gap-1">
                <button id="btn_filter" class="btn btn-primary btn-sm flex-fill">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <button id="btn_reset" class="btn btn-secondary btn-sm flex-fill">
                    <i class="fas fa-undo me-1"></i> Reset
                </button>
            </div>
        </div>

        <!-- DataTable -->
        <div class="table-responsive">
            <table id="tripsTable" class="table table-hover table-bordered align-middle w-100" style="font-size:.82rem;">
                <thead class="table-light">
                    <tr>
                        <th width="40">#</th>
                        <th>Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Tonase</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Modal</th>
                        <th>Hasil</th>
                        <th>Transport</th>
                        <th>Uang Jalan</th>
                        <th>Sisa UJ</th>
                        <th>Profit</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let table;

$(function () {
    table = $('#tripsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("trips.data") }}',
            data: function (d) {
                d.tanggal_awal = $('#filter_tanggal_awal').val();
                d.tanggal_akhir = $('#filter_tanggal_akhir').val();
                d.bulan = $('#filter_bulan').val();
                d.tahun = $('#filter_tahun').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
            { data: 'tanggal', name: 'tanggal' },
            { data: 'kendaraan', name: 'kendaraan' },
            { data: 'kapasitas_tonase', name: 'kapasitas_tonase', className: 'text-end' },
            { data: 'harga_beli', name: 'harga_beli', className: 'text-end' },
            { data: 'harga_jual', name: 'harga_jual', className: 'text-end' },
            { data: 'modal', name: 'modal', className: 'text-end' },
            { data: 'hasil', name: 'hasil', className: 'text-end' },
            { data: 'transport_amprah', name: 'transport_amprah', className: 'text-end' },
            { data: 'uang_jalan', name: 'uang_jalan', className: 'text-end' },
            { data: 'sisa_pembayaran_uang_jalan', name: 'sisa_pembayaran_uang_jalan', className: 'text-end' },
            { data: 'profit', name: 'profit', className: 'text-end' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
        ],
        order: [[1, 'desc']],
        pageLength: 25,
        language: {
            processing: '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat...',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            zeroRecords: 'Tidak ada data ditemukan',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(difilter dari _MAX_ total)',
            paginate: {
                first: '«', last: '»', next: '›', previous: '‹'
            }
        },
        responsive: true,
    });

    // Filter
    $('#btn_filter').on('click', function() { table.ajax.reload(); });
    $('#btn_reset').on('click', function() {
        $('#filter_tanggal_awal, #filter_tanggal_akhir').val('');
        $('#filter_bulan, #filter_tahun').val('');
        table.ajax.reload();
    });

    // Delete
    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Data?',
            text: 'Data trip akan dihapus secara permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/trips/' + id,
                    type: 'DELETE',
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: res.message,
                            timer: 2000,
                            showConfirmButton: false,
                        });
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        Swal.fire('Error!', 'Gagal menghapus data.', 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
