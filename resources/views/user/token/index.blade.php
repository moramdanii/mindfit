@extends('user.layout.default')

@section('title', 'My Tokens - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <h4 class="mb-0 text-white"><i data-feather="credit-card"></i> Kelola Token</h4>
            </div>
        </div>

        <!-- Token Statistics Cards -->
        <div class="row mb-4">
            <!-- Current Balance -->
            <div class="col-md-4 mb-3">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-body text-center" style="padding: 30px;">
                        <div style="width: 80px; height: 80px; margin: 0 auto 15px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i data-feather="zap" style="width: 40px; height: 40px; color: white;"></i>
                        </div>
                        <h6 class="text-muted mb-2">Saldo Token Saat Ini</h6>
                        <h2 style="color: #10b981; font-weight: bold; font-size: 36px;">{{ $currentBalance }}</h2>
                        <small class="text-muted">Token tersedia untuk digunakan</small>
                    </div>
                </div>
            </div>

            <!-- Total Used -->
            <div class="col-md-4 mb-3">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-body text-center" style="padding: 30px;">
                        <div style="width: 80px; height: 80px; margin: 0 auto 15px; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i data-feather="trending-down" style="width: 40px; height: 40px; color: white;"></i>
                        </div>
                        <h6 class="text-muted mb-2">Total Token Terpakai</h6>
                        <h2 style="color: #ef4444; font-weight: bold; font-size: 36px;">{{ $totalUsed }}</h2>
                        <small class="text-muted">Token yang sudah digunakan</small>
                    </div>
                </div>
            </div>

            <!-- Total Earned -->
            <div class="col-md-4 mb-3">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-body text-center" style="padding: 30px;">
                        <div style="width: 80px; height: 80px; margin: 0 auto 15px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i data-feather="trending-up" style="width: 40px; height: 40px; color: white;"></i>
                        </div>
                        <h6 class="text-muted mb-2">Total Token Diperoleh</h6>
                        <h2 style="color: #3b82f6; font-weight: bold; font-size: 36px;">{{ $totalEarned }}</h2>
                        <small class="text-muted">Akumulasi sejak awal</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Usage by Feature -->
        @if($usageByFeature->count() > 0)
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <h5 class="mb-0 text-white"><i data-feather="pie-chart"></i> Penggunaan Token Per Fitur</h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    @foreach($usageByFeature as $feature => $data)
                    <div class="col-md-3 mb-3">
                        <div style="background: #f8f9fa; padding: 20px; border-radius: 12px; text-align: center; border-left: 4px solid
                            @if($feature == 'zodiac') #667eea
                            @elseif($feature == 'bmi') #10b981
                            @elseif($feature == 'haid') #ec4899
                            @elseif($feature == 'mbti') #f59e0b
                            @else #6b7280
                            @endif;">
                            <h6 style="color: #6b7280; font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">{{ ucfirst($feature) }}</h6>
                            <h4 style="margin: 0; color: #1f2937;">{{ $data['tokens'] }} <small style="font-size: 14px; color: #6b7280;">token</small></h4>
                            <small style="color: #9ca3af;">{{ $data['count'] }} kali penggunaan</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Token Usage History -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <h5 class="mb-0 text-white"><i data-feather="clock"></i> Riwayat Penggunaan Token</h5>
            </div>
            <div class="card-body p-4">
                @if($allTokenUsage->count() > 0)
                    <div class="table-responsive">
                        <table id="token-table" class="table table-hover nowrap" style="width:100%">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>No</th>
                                    <th>Fitur</th>
                                    <th>Judul</th>
                                    <th>Token</th>
                                    <th>Tanggal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allTokenUsage as $index => $usage)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge" style="background:
                                            @if($usage->feature_type == 'zodiac') #667eea
                                            @elseif($usage->feature_type == 'bmi') #10b981
                                            @elseif($usage->feature_type == 'haid') #ec4899
                                            @elseif($usage->feature_type == 'mbti') #f59e0b
                                            @else #6b7280
                                            @endif; color: white;">
                                            {{ ucfirst($usage->feature_type) }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $usage->title }}</strong></td>
                                    <td>
                                        <span class="badge" style="background: #fbbf24; color: #000;">
                                            <i data-feather="zap" style="width: 12px; height: 12px;"></i> {{ $usage->tokens_used }}
                                        </span>
                                    </td>
                                    <td>{{ $usage->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        @if(isset($usage->type) && $usage->type === 'bodyfat')
                                            <a href="{{ route('user.bodyfat.result', $usage->original_id) }}" class="btn btn-sm btn-info" title="Detail">
                                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                            </a>
                                        @elseif(isset($usage->type) && $usage->type === 'period')
                                            <a href="{{ route('user.period.history') }}" class="btn btn-sm btn-info" title="Detail">
                                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                            </a>
                                        @elseif(isset($usage->type) && $usage->type === 'mbti')
                                            <a href="{{ route('user.history.show', 'mbti_' . $usage->original_id) }}" class="btn btn-sm btn-info" title="Detail">
                                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('user.history.show', $usage->id) }}" class="btn btn-sm btn-info" title="Detail">
                                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="background: #f8f9fa;">
                                <tr>
                                    <th>No</th>
                                    <th>Fitur</th>
                                    <th>Judul</th>
                                    <th>Token</th>
                                    <th>Tanggal</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div style="width: 120px; height: 120px; margin: 0 auto 20px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i data-feather="inbox" style="width: 60px; height: 60px; color: #9ca3af;"></i>
                        </div>
                        <h5 style="color: #6b7280;">Belum Ada Riwayat Penggunaan Token</h5>
                        <p class="text-muted">Gunakan fitur-fitur MindFit untuk mulai menggunakan token Anda</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- DataTables CSS & JS -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    feather.replace();

    // Initialize DataTable
    var table = $('#token-table').DataTable({
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        scrollX: true,
        scrollCollapse: true,
        pageLength: 10,
        order: [[4, 'desc']], // Sort by date descending
        columnDefs: [
            { orderable: false, targets: 5 },
            { className: "text-center", targets: [0, 1, 3, 5] }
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
    table.on('draw.dt', function() {
        feather.replace();
    });
</script>
<style>
    /* Table styling */
    #token-table {
        font-size: 14px;
        background: white;
    }

    #token-table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #token-table tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #token-table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #token-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #token-table tfoot th {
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
    #token-table .btn {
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
