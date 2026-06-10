@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('breadcrumb')
<li class="breadcrumb-item">Laporan</li>
<li class="breadcrumb-item active">Bulanan</li>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-filter me-2 text-primary"></i>Filter Laporan Bulanan</div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.monthly') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                        <option value="{{ $i + 1 }}" {{ $bulan == $i + 1 ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    @include('reports.partials.summary-cards', ['data' => $data])
</div>

<div class="d-flex gap-2 mb-3">
    <a href="{{ route('reports.export-excel', ['type' => 'monthly', 'bulan' => $bulan, 'tahun' => $tahun]) }}"
       class="btn btn-success btn-sm">
        <i class="fas fa-file-excel me-1"></i> Export Excel
    </a>
    <a href="{{ route('reports.export-pdf', ['type' => 'monthly', 'bulan' => $bulan, 'tahun' => $tahun]) }}"
       class="btn btn-danger btn-sm">
        <i class="fas fa-file-pdf me-1"></i> Export PDF
    </a>
    <button onclick="window.print()" class="btn btn-secondary btn-sm">
        <i class="fas fa-print me-1"></i> Print
    </button>
</div>

@include('reports.partials.trips-table', ['trips' => $data['trips']])
@endsection
