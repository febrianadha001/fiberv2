@extends('layouts.app')

@section('title', 'Activity Log')

@section('breadcrumb')
<li class="breadcrumb-item active">Activity Log</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><i class="fas fa-history me-2 text-primary"></i>Riwayat Aktivitas User</div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="activityTable" class="table table-hover table-bordered align-middle w-100" style="font-size:.82rem;">
                <thead class="table-light">
                    <tr>
                        <th width="40" class="text-center">#</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $i => $log)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            <div class="fw-500">{{ $log->user->name ?? '-' }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $log->user->role ?? '' }}</div>
                        </td>
                        <td>
                            @php
                                $activityColors = [
                                    'Login' => 'success',
                                    'Logout' => 'secondary',
                                    'Tambah Data' => 'primary',
                                    'Edit Data' => 'warning',
                                    'Hapus Data' => 'danger',
                                    'Export Excel' => 'info',
                                    'Export PDF' => 'info',
                                    'Update Pengaturan' => 'dark',
                                ];
                                $color = $activityColors[$log->activity] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ $log->activity }}</span>
                        </td>
                        <td>{{ $log->module }}</td>
                        <td>{{ $log->description }}</td>
                        <td><code style="font-size:.75rem;">{{ $log->ip_address }}</code></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada aktivitas tercatat</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    $('#activityTable').DataTable({
        searching: true,
        paging: false,
        info: false,
        order: [],
        language: {
            search: 'Cari:',
            zeroRecords: 'Tidak ada data ditemukan',
        },
        responsive: true,
    });
});
</script>
@endpush
