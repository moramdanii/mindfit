@extends('admin.layout.default')

@section('title', 'Kelola Body Fat Test - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <h4 class="mb-0 text-white"><i data-feather="activity"></i> Kelola Body Fat Test</h4>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-body" style="padding: 25px;">
                <div class="table-responsive">
                    <table id="bodyFatTable" class="table table-hover nowrap" style="width:100%">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>User</th>
                                <th>BMI</th>
                                <th>Body Fat %</th>
                                <th>Kategori</th>
                                <th>Tanggal Test</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bodyFatTests as $index => $test)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($test->user->profile_image)
                                            <img src="{{ asset('storage/' . $test->user->profile_image) }}"
                                                 class="rounded-circle me-2"
                                                 style="width: 35px; height: 35px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                 style="width: 35px; height: 35px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-weight: bold;">
                                                {{ substr($test->user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div>{{ $test->user->name }}</div>
                                            <small class="text-muted">{{ $test->user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><strong>{{ $test->bmi }}</strong></td>
                                <td><strong class="text-primary">{{ $test->body_fat_percentage }}%</strong></td>
                                <td>
                                    @php
                                        $badgeClass = match($test->category) {
                                            'Kurang Lemak' => 'bg-danger',
                                            'Normal' => 'bg-success',
                                            'Berlebih' => 'bg-warning text-dark',
                                            'Obesitas' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $test->category }}</span>
                                </td>
                                <td>{{ $test->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.bodyfat-results.show', $test->id) }}"
                                           class="btn btn-sm btn-info"
                                           title="Lihat Detail">
                                            <i data-feather="eye"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-sm btn-danger"
                                                onclick="deleteTest({{ $test->id }}, '{{ $test->user->name }}')"
                                                title="Hapus">
                                            <i data-feather="trash-2"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>User</th>
                                <th>BMI</th>
                                <th>Body Fat %</th>
                                <th>Kategori</th>
                                <th>Tanggal Test</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form (hidden) -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
    feather.replace();

    // Initialize DataTable
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#bodyFatTable')) {
            $('#bodyFatTable').DataTable({
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            scrollX: true,
            scrollCollapse: true,
            pageLength: 10,
            order: [[5, 'desc']], // Sort by date
            columnDefs: [
                { orderable: false, targets: 6 },
                { className: "text-center", targets: [0, 2, 3, 6] }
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
        $('#bodyFatTable').on('draw.dt', function() {
            feather.replace();
        });
        }
    });

    // Delete confirmation
    function deleteTest(id, userName) {
        Swal.fire({
            title: 'Hapus Data Body Fat Test?',
            html: `Data test dari user <strong>${userName}</strong> akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form');
                form.action = `/admin/bodyfat-results/${id}`;
                form.submit();
            }
        });
    }
</script>
<style>
    /* Table styling */
    #bodyFatTable {
        font-size: 14px;
        background: white;
    }

    #bodyFatTable thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #bodyFatTable tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #bodyFatTable tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #bodyFatTable tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #bodyFatTable tfoot th {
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
    #bodyFatTable .btn {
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
