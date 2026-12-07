@extends('admin.layout.default')

@section('title', 'Period Tracker - Statistik')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; background: linear-gradient(135deg, #667eea, #764ba2);">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1" style="opacity: 0.9;">Total Pencatatan</h6>
                                <h2 class="mb-0 font-weight-bold">{{ $totalLogs }}</h2>
                            </div>
                            <div style="font-size: 48px; opacity: 0.3;">
                                <i data-feather="clipboard"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; background: linear-gradient(135deg, #f093fb, #f5576c);">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1" style="opacity: 0.9;">Pengguna Aktif</h6>
                                <h2 class="mb-0 font-weight-bold">{{ $activeUsers }}</h2>
                            </div>
                            <div style="font-size: 48px; opacity: 0.3;">
                                <i data-feather="users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1" style="opacity: 0.9;">Periode Berlangsung</h6>
                                <h2 class="mb-0 font-weight-bold">{{ $ongoingPeriods }}</h2>
                            </div>
                            <div style="font-size: 48px; opacity: 0.3;">
                                <i data-feather="activity"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Link -->
        <div class="mb-3">
            <a href="{{ route('admin.period.tips.index') }}" class="btn btn-primary" style="border-radius: 10px;">
                <i data-feather="lightbulb"></i> Kelola Tips Kesehatan
            </a>
        </div>

        <!-- Recent Logs Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="calendar"></i> Pencatatan Terakhir</h4>
                </div>
            </div>
            <div class="card-body p-4">
                @if($recentLogs->count() > 0)
                    <div class="table-responsive">
                        <table id="period-logs-table" class="table table-hover nowrap" style="width:100%">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>No</th>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th>Dicatat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLogs as $index => $log)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $log->user->name }}</strong></td>
                                    <td>{{ $log->user->email }}</td>
                                    <td>{{ \Carbon\Carbon::parse($log->start_date)->format('d M Y') }}</td>
                                    <td>
                                        @if($log->end_date)
                                            {{ \Carbon\Carbon::parse($log->end_date)->format('d M Y') }}
                                        @else
                                            <span class="badge" style="background: #fbbf24; color: white;">Berlangsung</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->period_length ? round($log->period_length) . ' hari' : '-' }}</td>
                                    <td>
                                        @if($log->end_date)
                                            <span class="badge" style="background: #22c55e; color: white;">Selesai</span>
                                        @else
                                            <span class="badge" style="background: #3b82f6; color: white;">Aktif</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->created_at->diffForHumans() }}</td>
                                    <td>
                                        <div style="white-space: nowrap;">
                                            <a href="{{ route('admin.period.show', $log->user_id) }}" class="btn btn-sm btn-info" title="Lihat User">
                                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="background: #f8f9fa;">
                                <tr>
                                    <th>No</th>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th>Dicatat</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i data-feather="inbox" style="width: 64px; height: 64px; color: #cbd5e1; margin-bottom: 16px;"></i>
                        <p class="text-muted">Belum ada data pencatatan periode.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    // Initialize DataTable
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#period-logs-table')) {
            $('#period-logs-table').DataTable({
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            scrollX: true,
            scrollCollapse: true,
            pageLength: 10,
            order: [[7, 'desc']], // Sort by created_at descending
            columnDefs: [
                { orderable: false, targets: 8 },
                { className: "text-center", targets: [0, 5, 6, 8] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                },
                emptyTable: "Tidak ada data tersedia",
                zeroRecords: "Tidak ada data yang cocok"
            }
        });

        // Re-init feather icons after table draw
        $('#period-logs-table').on('draw.dt', function() {
            feather.replace();
            });
        }
    });
</script>
<style>
    /* Table styling */
    #period-logs-table {
        font-size: 14px;
        background: white;
    }

    #period-logs-table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #period-logs-table tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #period-logs-table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #period-logs-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #period-logs-table tfoot th {
        font-weight: 600;
        color: #374151;
        border-top: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    /* Remove striped effect */
    .table-striped > tbody > tr:nth-of-type(odd) > * {
        background-color: white;
    }

    /* Button styling */
    #period-logs-table .btn {
        margin: 0 2px;
        padding: 4px 8px;
    }

    /* DataTables controls */
    .dataTables_wrapper .row {
        margin-bottom: 20px;
    }

    .dataTables_wrapper .dataTables_length {
        float: left;
    }

    .dataTables_wrapper .dataTables_length label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }

    .dataTables_wrapper .dataTables_filter {
        float: right;
        text-align: right;
    }

    .dataTables_wrapper .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 8px 16px;
        width: 250px;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 6px 12px;
        min-width: 70px;
    }

    /* Scrollbar styling */
    .dataTables_wrapper .dataTables_scroll {
        overflow: auto;
    }

    .dataTables_wrapper .dataTables_scrollBody {
        border-left: none !important;
    }

    /* Badge styling */
    .badge {
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 6px;
    }
</style>
@endsection
