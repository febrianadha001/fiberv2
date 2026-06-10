<!-- Summary Cards Partial -->
@php
    $summaryItems = [
        ['label' => 'Total Trip', 'value' => number_format($data['total_trip']) . ' trip', 'icon' => 'fa-route', 'color' => 'primary'],
        ['label' => 'Total Tonase', 'value' => number_format($data['total_tonase'], 2, ',', '.') . ' ton', 'icon' => 'fa-weight-hanging', 'color' => 'purple'],
        ['label' => 'Total Modal', 'value' => 'Rp ' . number_format($data['total_modal'], 0, ',', '.'), 'icon' => 'fa-wallet', 'color' => 'warning'],
        ['label' => 'Total Hasil', 'value' => 'Rp ' . number_format($data['total_hasil'], 0, ',', '.'), 'icon' => 'fa-hand-holding-dollar', 'color' => 'info'],
        ['label' => 'Total Transport', 'value' => 'Rp ' . number_format($data['total_transport'], 0, ',', '.'), 'icon' => 'fa-truck', 'color' => 'secondary'],
        ['label' => 'Total Uang Jalan', 'value' => 'Rp ' . number_format($data['total_uang_jalan'], 0, ',', '.'), 'icon' => 'fa-money-bill-wave', 'color' => 'orange'],
        ['label' => 'Total Profit', 'value' => 'Rp ' . number_format($data['total_profit'], 0, ',', '.'), 'icon' => 'fa-chart-line', 'color' => $data['total_profit'] >= 0 ? 'success' : 'danger'],
    ];
@endphp

@foreach($summaryItems as $item)
<div class="col-6 col-md-4 col-xl-3">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-2 rounded-2 bg-{{ $item['color'] == 'purple' ? 'primary' : $item['color'] }} bg-opacity-10">
                    <i class="fas {{ $item['icon'] }} text-{{ $item['color'] == 'purple' ? 'primary' : $item['color'] }}" style="width:20px;text-align:center;"></i>
                </div>
                <div>
                    <div style="font-size:.72rem;color:#6c757d;font-weight:500;">{{ $item['label'] }}</div>
                    <div style="font-size:.95rem;font-weight:700;color:#1a1f2e;">{{ $item['value'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
