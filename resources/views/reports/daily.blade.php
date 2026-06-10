@extends('layouts.app')

@section('title', 'Laporan Harian')

@section('breadcrumb')
<li class="breadcrumb-item">Laporan</li>
<li class="breadcrumb-item active">Harian</li>
@endsection

@section('content')
<!-- Filter Card -->
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-filter me-2 text-primary"></i>Filter Laporan Harian</div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.daily') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control" value="{{ $tanggalAwal }}">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}">
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    @include('reports.partials.summary-cards', ['data' => $data])
</div>

<!-- Export Buttons -->
<div class="d-flex gap-2 mb-3">
    <a href="{{ route('reports.export-excel', ['type' => 'daily', 'tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}"
       class="btn btn-success btn-sm">
        <i class="fas fa-file-excel me-1"></i> Export Excel
    </a>
    <a href="{{ route('reports.export-pdf', ['type' => 'daily', 'tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}"
       class="btn btn-danger btn-sm">
        <i class="fas fa-file-pdf me-1"></i> Export PDF
    </a>
    <button onclick="window.print()" class="btn btn-secondary btn-sm">
        <i class="fas fa-print me-1"></i> Print
    </button>
</div>

<!-- Data Table -->
@include('reports.partials.trips-table', ['trips' => $data['trips']])
@endsection
