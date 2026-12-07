@extends('user.layout.default')

@section('title', 'History - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <h4 class="mb-0 text-white"><i data-feather="clock"></i> Riwayat Aktivitas</h4>
            </div>
            <div class="card-body" style="padding: 30px;">
                @if($allHistories->count() > 0)
                    <!-- Filter Category -->
                    <div class="mb-4">
                        <label class="form-label"><strong>Filter Kategori:</strong></label>
                        <div class="d-flex gap-2 flex-wrap" id="category-filter">
                            <button class="btn btn-sm category-btn active" data-category="all"
                                    style="border: 2px solid #6fa8ff; background: #6fa8ff; color: white;">
                                <i data-feather="grid"></i> Semua
                            </button>
                            <button class="btn btn-sm category-btn" data-category="zodiac"
                                    style="border: 2px solid #667eea; background: white; color: #667eea;">
                                <i data-feather="star"></i> Zodiac
                            </button>
                            <button class="btn btn-sm category-btn" data-category="bmi"
                                    style="border: 2px solid #10b981; background: white; color: #10b981;">
                                <i data-feather="activity"></i> Body Fat / BMI
                            </button>
                            <button class="btn btn-sm category-btn" data-category="mbti"
                                    style="border: 2px solid #f59e0b; background: white; color: #f59e0b;">
                                <i data-feather="users"></i> MBTI
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="history-table" class="table table-hover nowrap" style="width:100%">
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
                                @foreach($allHistories as $index => $history)
                                <tr data-category="{{ $history->feature_type }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge" style="background:
                                            @if($history->feature_type == 'zodiac') #667eea
                                            @elseif($history->feature_type == 'bmi') #10b981
                                            @elseif($history->feature_type == 'mbti') #f59e0b
                                            @else #6b7280
                                            @endif; color: white;">
                                            {{ ucfirst($history->feature_type) }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $history->title }}</strong></td>
                                    <td>
                                        <span class="badge" style="background: #fbbf24; color: #000;">
                                            <i data-feather="zap" style="width: 12px; height: 12px;"></i> {{ $history->tokens_used }}
                                        </span>
                                    </td>
                                    <td>{{ $history->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        @if(isset($history->type) && $history->type === 'bodyfat')
                                            <a href="{{ route('user.bodyfat.result', $history->original_id) }}" class="btn btn-sm btn-info" title="Detail">
                                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('user.history.show', $history->id) }}" class="btn btn-sm btn-info" title="Detail">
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
                        <div style="font-size: 64px; color: #d1d5db; margin-bottom: 20px;">
                            <i data-feather="inbox"></i>
                        </div>
                        <h5>Belum Ada Riwayat</h5>
                        <p class="text-muted">Mulai gunakan fitur untuk melihat riwayat aktivitas Anda</p>
                        <a href="{{ route('user.zodiac.index') }}" class="btn btn-primary mt-3">
                            <i data-feather="star"></i> Cek Zodiac
                        </a>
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
    var table = $('#history-table').DataTable({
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
    $('#history-table').on('draw.dt', function() {
        feather.replace();
    });

    // Category filter functionality
    $('.category-btn').on('click', function() {
        var category = $(this).data('category');

        // Update active button
        $('.category-btn').removeClass('active').each(function() {
            var btnCategory = $(this).data('category');
            var borderColor, bgColor, textColor;

            if (btnCategory === 'all') {
                borderColor = '#667eea';
                bgColor = 'white';
                textColor = '#667eea';
            } else if (btnCategory === 'zodiac') {
                borderColor = '#667eea';
                bgColor = 'white';
                textColor = '#667eea';
            } else if (btnCategory === 'bmi') {
                borderColor = '#10b981';
                bgColor = 'white';
                textColor = '#10b981';
            } else if (btnCategory === 'mbti') {
                borderColor = '#f59e0b';
                bgColor = 'white';
                textColor = '#f59e0b';
            }

            $(this).css({
                'border': '2px solid ' + borderColor,
                'background': bgColor,
                'color': textColor
            });
        });

        $(this).addClass('active');
        var activeColor = category === 'all' ? '#667eea' :
                         category === 'zodiac' ? '#667eea' :
                         category === 'bmi' ? '#10b981' :
                         category === 'mbti' ? '#f59e0b' : '#667eea';
        $(this).css({
            'background': activeColor,
            'color': 'white'
        });

        // Filter DataTable
        if (category === 'all') {
            table.column(1).search('').draw();
        } else {
            table.column(1).search(category, false, false).draw();
        }
    });
</script>

<style>
    /* Table styling */
    #history-table {
        font-size: 14px;
        background: white;
    }

    #history-table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #history-table tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #history-table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #history-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #history-table tfoot th {
        font-weight: 600;
        color: #374151;
        border-top: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    /* Button styling */
    #history-table .btn {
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

    /* Category buttons */
    .category-btn {
        transition: all 0.3s;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 500;
    }

    .category-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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
