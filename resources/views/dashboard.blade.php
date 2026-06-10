@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Year Filter -->
<div class="row mb-3">
    <div class="col-12">
        <form method="GET" action="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 justify-content-end">
            <label class="form-label mb-0 fw-500 text-muted" style="font-size:.875rem;">Tahun:</label>
            <select name="year" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Total Trip', 'value' => number_format($data['total_trip']), 'icon' => 'fa-route', 'color' => '#4361ee', 'bg' => '#eef0fd', 'suffix' => ' trip'],
            ['label' => 'Total Tonase', 'value' => number_format($data['total_tonase'], 2, ',', '.'), 'icon' => 'fa-weight-hanging', 'color' => '#7209b7', 'bg' => '#f3e8fd', 'suffix' => ' ton'],
            ['label' => 'Total Modal', 'value' => 'Rp ' . number_format($data['total_modal'], 0, ',', '.'), 'icon' => 'fa-wallet', 'color' => '#e85d04', 'bg' => '#fff0e8', 'suffix' => ''],
            ['label' => 'Total Hasil', 'value' => 'Rp ' . number_format($data['total_hasil'], 0, ',', '.'), 'icon' => 'fa-hand-holding-dollar', 'color' => '#0077b6', 'bg' => '#e0f4fd', 'suffix' => ''],
            ['label' => 'Total Transport', 'value' => 'Rp ' . number_format($data['total_transport'], 0, ',', '.'), 'icon' => 'fa-truck', 'color' => '#e63946', 'bg' => '#fde8ea', 'suffix' => ''],
            ['label' => 'Total Uang Jalan', 'value' => 'Rp ' . number_format($data['total_uang_jalan'], 0, ',', '.'), 'icon' => 'fa-money-bill-wave', 'color' => '#f77f00', 'bg' => '#fff3e0', 'suffix' => ''],
            ['label' => 'Total Profit', 'value' => 'Rp ' . number_format($data['total_profit'], 0, ',', '.'), 'icon' => 'fa-chart-line', 'color' => $data['total_profit'] >= 0 ? '#2dc653' : '#e63946', 'bg' => $data['total_profit'] >= 0 ? '#e8fced' : '#fde8ea', 'suffix' => ''],
        ];
    @endphp

    @foreach($cards as $card)
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card shadow-sm">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">{{ $card['label'] }}</div>
                    <div class="stat-value" style="font-size:1.15rem;">{{ $card['value'] }}{{ $card['suffix'] }}</div>
                </div>
                <div class="stat-icon" style="background:{{ $card['bg'] }};color:{{ $card['color'] }};">
                    <i class="fas {{ $card['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <!-- Profit Bulanan -->
    <div class="col-12 col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="fas fa-chart-bar me-2 text-primary"></i>Profit Bulanan {{ $year }}</span>
            </div>
            <div class="card-body">
                <canvas id="profitChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Trip Bulanan -->
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <span><i class="fas fa-chart-pie me-2 text-success"></i>Trip per Bulan {{ $year }}</span>
            </div>
            <div class="card-body d-flex align-items-center">
                <canvas id="tripChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Tonase Bulanan -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-weight me-2 text-warning"></i>Tonase Bulanan {{ $year }}</span>
            </div>
            <div class="card-body">
                <canvas id="tonaseChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Pengeluaran Bulanan -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-chart-area me-2 text-danger"></i>Pengeluaran Bulanan {{ $year }}</span>
            </div>
            <div class="card-body">
                <canvas id="pengeluaranChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chartData = @json($data['chart']);

const chartDefaults = {
    responsive: true,
    plugins: {
        legend: { display: false },
        tooltip: {
            callbacks: {
                label: function(ctx) {
                    return ' Rp ' + ctx.raw.toLocaleString('id-ID');
                }
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: { color: 'rgba(0,0,0,.05)' },
            ticks: {
                callback: function(v) {
                    if (v >= 1000000) return 'Rp ' + (v/1000000).toFixed(1) + 'jt';
                    return 'Rp ' + v.toLocaleString('id-ID');
                }
            }
        },
        x: { grid: { display: false } }
    }
};

// Profit Chart
new Chart(document.getElementById('profitChart'), {
    type: 'bar',
    data: {
        labels: chartData.labels,
        datasets: [{
            label: 'Profit',
            data: chartData.profit,
            backgroundColor: chartData.profit.map(v => v >= 0 ? 'rgba(45,198,83,.7)' : 'rgba(230,57,70,.7)'),
            borderRadius: 6,
        }]
    },
    options: {
        ...chartDefaults,
        plugins: {
            ...chartDefaults.plugins,
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return ' Rp ' + ctx.raw.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});

// Trip Chart (Doughnut)
new Chart(document.getElementById('tripChart'), {
    type: 'doughnut',
    data: {
        labels: chartData.labels,
        datasets: [{
            data: chartData.trip,
            backgroundColor: [
                '#4361ee','#7209b7','#e85d04','#0077b6','#e63946',
                '#f77f00','#2dc653','#3a0ca3','#4cc9f0','#f72585',
                '#06d6a0','#ffd166'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { size: 11 }, padding: 10 }
            }
        },
        cutout: '65%'
    }
});

// Tonase Chart
new Chart(document.getElementById('tonaseChart'), {
    type: 'line',
    data: {
        labels: chartData.labels,
        datasets: [{
            label: 'Tonase',
            data: chartData.tonase,
            borderColor: '#f77f00',
            backgroundColor: 'rgba(247,127,0,.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#f77f00',
            pointRadius: 4,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,.05)' },
                ticks: { callback: v => v + ' ton' }
            },
            x: { grid: { display: false } }
        }
    }
});

// Pengeluaran Chart
new Chart(document.getElementById('pengeluaranChart'), {
    type: 'line',
    data: {
        labels: chartData.labels,
        datasets: [{
            label: 'Pengeluaran',
            data: chartData.pengeluaran,
            borderColor: '#e63946',
            backgroundColor: 'rgba(230,57,70,.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#e63946',
            pointRadius: 4,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        ...chartDefaults,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID')
                }
            }
        }
    }
});
</script>
@endpush
