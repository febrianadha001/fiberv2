<!-- Trips Table Partial -->
<div class="card">
    <div class="card-header"><i class="fas fa-table me-2 text-primary"></i>Detail Data Trip</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered table-sm align-middle mb-0" style="font-size:.8rem;">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" width="40">#</th>
                        <th>Tanggal</th>
                        <th>Kendaraan</th>
                        <th class="text-end">Tonase</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-end">Modal</th>
                        <th class="text-end">Hasil</th>
                        <th class="text-end">Transport</th>
                        <th class="text-end">Uang Jalan</th>
                        <th class="text-end">Sisa UJ</th>
                        <th class="text-end">Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips as $i => $trip)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $trip->tanggal->format('d/m/Y') }}</td>
                        <td class="fw-500">{{ $trip->kendaraan }}</td>
                        <td class="text-end">{{ number_format($trip->kapasitas_tonase, 2, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trip->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trip->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trip->modal, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trip->hasil, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trip->transport_amprah, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trip->uang_jalan, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trip->sisa_pembayaran_uang_jalan, 0, ',', '.') }}</td>
                        <td class="text-end fw-600 {{ $trip->profit >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($trip->profit, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-4 text-muted">Tidak ada data ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($trips->count() > 0)
                <tfoot class="table-secondary fw-bold" style="font-size:.78rem;">
                    <tr>
                        <td colspan="3" class="text-end">TOTAL:</td>
                        <td class="text-end">{{ number_format($trips->sum('kapasitas_tonase'), 2, ',', '.') }}</td>
                        <td colspan="2"></td>
                        <td class="text-end">{{ number_format($trips->sum('modal'), 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trips->sum('hasil'), 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trips->sum('transport_amprah'), 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trips->sum('uang_jalan'), 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($trips->sum('sisa_pembayaran_uang_jalan'), 0, ',', '.') }}</td>
                        <td class="text-end {{ $trips->sum('profit') >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($trips->sum('profit'), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
