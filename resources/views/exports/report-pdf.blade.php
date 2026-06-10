<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Trip</title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; margin: 0; padding: 0; }
        body { padding: 10px; }

        .header { text-align: center; margin-bottom: 15px; }
        .header .company { font-size: 13pt; font-weight: bold; margin-bottom: 3px; }
        .header .title { font-size: 11pt; font-weight: bold; margin-bottom: 2px; }
        .header .period { font-size: 9pt; color: #555; }
        .header hr { border: 1px solid #333; margin: 8px 0; }

        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        thead th {
            background: #2563eb;
            color: #fff;
            padding: 5px 4px;
            text-align: center;
            border: 1px solid #1d4ed8;
            font-size: 8pt;
        }
        tbody td {
            padding: 4px;
            border: 1px solid #ddd;
            font-size: 8pt;
        }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        tfoot td {
            background: #1e3a5f;
            color: #fff;
            padding: 5px 4px;
            border: 1px solid #1d4ed8;
            font-weight: bold;
            font-size: 8pt;
        }

        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .profit-pos { color: #15803d; font-weight: bold; }
        .profit-neg { color: #dc2626; font-weight: bold; }

        .summary-box {
            margin-top: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px 12px;
            background: #f8f9fa;
        }
        .summary-box table { margin: 0; }
        .summary-box td { border: none; padding: 2px 8px; }
        .summary-box .label { color: #555; }
        .summary-box .val { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">{{ $setting->nama_perusahaan ?? 'Monitoring Fiber' }}</div>
        <div class="title">LAPORAN DATA TRIP</div>
        <div class="period">{{ $filterLabel }}</div>
        <hr>
    </div>

    <table>
        <thead>
            <tr>
                <th width="25">#</th>
                <th width="55">Tanggal</th>
                <th width="70">Kendaraan</th>
                <th width="45">Tonase</th>
                <th width="60">Harga Beli</th>
                <th width="60">Harga Jual</th>
                <th width="65">Modal</th>
                <th width="65">Hasil</th>
                <th width="65">Transport</th>
                <th width="65">Uang Jalan</th>
                <th width="65">Sisa UJ</th>
                <th width="70">Profit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['trips'] as $i => $trip)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $trip->tanggal->format('d/m/Y') }}</td>
                <td>{{ $trip->kendaraan }}</td>
                <td class="text-end">{{ number_format($trip->kapasitas_tonase, 2, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trip->harga_beli, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trip->harga_jual, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trip->modal, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trip->hasil, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trip->transport_amprah, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trip->uang_jalan, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trip->sisa_pembayaran_uang_jalan, 0, ',', '.') }}</td>
                <td class="text-end {{ $trip->profit >= 0 ? 'profit-pos' : 'profit-neg' }}">
                    {{ number_format($trip->profit, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr><td colspan="12" class="text-center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
        @if(count($data['trips']) > 0)
        <tfoot>
            <tr>
                <td colspan="3" class="text-end">TOTAL</td>
                <td class="text-end">{{ number_format($data['total_tonase'], 2, ',', '.') }}</td>
                <td colspan="2"></td>
                <td class="text-end">{{ number_format($data['total_modal'], 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($data['total_hasil'], 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($data['total_transport'], 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($data['total_uang_jalan'], 0, ',', '.') }}</td>
                <td></td>
                <td class="text-end {{ $data['total_profit'] >= 0 ? 'profit-pos' : 'profit-neg' }}">
                    {{ number_format($data['total_profit'], 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="summary-box" style="margin-top:12px;">
        <table>
            <tr>
                <td class="label" width="150">Total Trip</td>
                <td>:</td>
                <td class="val">{{ number_format($data['total_trip']) }} trip</td>
                <td width="30"></td>
                <td class="label" width="150">Total Modal</td>
                <td>:</td>
                <td class="val">Rp {{ number_format($data['total_modal'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total Tonase</td>
                <td>:</td>
                <td class="val">{{ number_format($data['total_tonase'], 2, ',', '.') }} ton</td>
                <td></td>
                <td class="label">Total Hasil</td>
                <td>:</td>
                <td class="val">Rp {{ number_format($data['total_hasil'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total Transport</td>
                <td>:</td>
                <td class="val">Rp {{ number_format($data['total_transport'], 0, ',', '.') }}</td>
                <td></td>
                <td class="label">Total Profit</td>
                <td>:</td>
                <td class="val {{ $data['total_profit'] >= 0 ? 'profit-pos' : 'profit-neg' }}">
                    Rp {{ number_format($data['total_profit'], 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    <div style="margin-top:20px;font-size:7.5pt;color:#777;text-align:right;">
        Dicetak: {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
