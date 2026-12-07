@extends('admin.layout.default')

@section('title', 'Manage Zodiac - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="star"></i> Kelola Zodiac</h4>
                    <a href="{{ route('admin.zodiac.create') }}" class="btn btn-light btn-sm">
                        <i data-feather="plus"></i> Tambah Zodiac
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="zodiac-table" class="table table-hover nowrap" style="width:100%">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Symbol</th>
                                <th>Element</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Akhir</th>
                                <th>Description</th>
                                <th>Characteristics</th>
                                <th>Strengths</th>
                                <th>Weaknesses</th>
                                <th>Lucky Color</th>
                                <th>Lucky Number</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($zodiacs as $index => $zodiac)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $zodiac->name }}</strong></td>
                                <td>{{ $zodiac->symbol }}</td>
                                <td>
                                    <span class="badge" style="background: {{ $zodiac->element == 'Fire' ? '#ef4444' : ($zodiac->element == 'Earth' ? '#84cc16' : ($zodiac->element == 'Air' ? '#06b6d4' : '#3b82f6')) }}; color: white;">
                                        {{ $zodiac->element }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::create(null, $zodiac->start_month, $zodiac->start_day)->format('d M') }}</td>
                                <td>{{ \Carbon\Carbon::create(null, $zodiac->end_month, $zodiac->end_day)->format('d M') }}</td>
                                <td><div style="max-width: 250px; white-space: normal;">{{ Str::limit($zodiac->description, 80) }}</div></td>
                                <td><div style="max-width: 200px; white-space: normal;">{{ Str::limit($zodiac->characteristics, 60) }}</div></td>
                                <td><div style="max-width: 180px; white-space: normal;">{{ Str::limit($zodiac->strengths, 50) }}</div></td>
                                <td><div style="max-width: 180px; white-space: normal;">{{ Str::limit($zodiac->weaknesses, 50) }}</div></td>
                                <td>{{ $zodiac->lucky_color }}</td>
                                <td>{{ $zodiac->lucky_number }}</td>
                                <td>
                                    <div style="white-space: nowrap;">
                                        <a href="{{ route('admin.zodiac.show', $zodiac->id) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="{{ route('admin.zodiac.edit', $zodiac->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i data-feather="edit" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="deleteZodiac({{ $zodiac->id }}, '{{ $zodiac->name }}')">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $zodiac->id }}" action="{{ route('admin.zodiac.destroy', $zodiac->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Symbol</th>
                                <th>Element</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Akhir</th>
                                <th>Description</th>
                                <th>Characteristics</th>
                                <th>Strengths</th>
                                <th>Weaknesses</th>
                                <th>Lucky Color</th>
                                <th>Lucky Number</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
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
        if (!$.fn.DataTable.isDataTable('#zodiac-table')) {
            $('#zodiac-table').DataTable({
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            scrollX: true,
            scrollCollapse: true,
            pageLength: 10,
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: 12 },
                { className: "text-center", targets: [0, 3, 10, 11, 12] }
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
        $('#zodiac-table').on('draw.dt', function() {
            feather.replace();
            });
        }
    });

    // Delete confirmation
    function deleteZodiac(id, name) {
        Swal.fire({
            title: 'Hapus Zodiac?',
            text: "Apakah Anda yakin ingin menghapus zodiac '" + name + "'?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>

<style>
    /* Table styling */
    #zodiac-table {
        font-size: 14px;
        background: white;
    }

    #zodiac-table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #zodiac-table tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #zodiac-table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #zodiac-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #zodiac-table tfoot th {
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
    #zodiac-table .btn {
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
