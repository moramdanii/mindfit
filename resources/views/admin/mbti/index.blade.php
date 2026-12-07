@extends('admin.layout.default')

@section('title', 'Manage MBTI Questions - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="help-circle"></i> Kelola Pertanyaan MBTI</h4>
                    <a href="{{ route('admin.mbti-questions.create') }}" class="btn btn-light btn-sm">
                        <i data-feather="plus"></i> Tambah Pertanyaan
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="mbti-table" class="table table-hover nowrap" style="width:100%">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>Pertanyaan</th>
                                <th>Dimensi</th>
                                <th>Arah</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($questions as $index => $question)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $question->question }}</strong></td>
                                <td>
                                    <span class="badge" style="background:
                                        @if($question->dimension == 'EI') #3b82f6
                                        @elseif($question->dimension == 'SN') #10b981
                                        @elseif($question->dimension == 'TF') #f59e0b
                                        @else #ef4444
                                        @endif; color: white;">
                                        {{ $question->dimension }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge" style="background: {{ $question->direction == 'positive' ? '#10b981' : '#ef4444' }}; color: white;">
                                        {{ ucfirst($question->direction) }}
                                    </span>
                                </td>
                                <td>
                                    <div style="white-space: nowrap;">
                                        <a href="{{ route('admin.mbti-questions.edit', $question->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i data-feather="edit" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="deleteQuestion({{ $question->id }}, '{{ Str::limit($question->question, 30) }}')">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $question->id }}" action="{{ route('admin.mbti-questions.destroy', $question->id) }}" method="POST" style="display: none;">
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
                                <th>Pertanyaan</th>
                                <th>Dimensi</th>
                                <th>Arah</th>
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
        if (!$.fn.DataTable.isDataTable('#mbti-table')) {
            $('#mbti-table').DataTable({
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                scrollX: true,
                scrollCollapse: true,
                pageLength: 10,
                order: [[0, 'asc']],
                columnDefs: [
                    { orderable: false, targets: 4 },
                    { className: "text-center", targets: [0, 2, 3, 4] }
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

            $('#mbti-table').on('draw.dt', function() {
                feather.replace();
            });
        }
    });

    // Delete confirmation
    function deleteQuestion(id, question) {
        Swal.fire({
            title: 'Hapus Pertanyaan?',
            text: "Apakah Anda yakin ingin menghapus '" + question + "'?",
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
    #mbti-table {
        font-size: 14px;
        background: white;
    }

    #mbti-table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #mbti-table tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #mbti-table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #mbti-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #mbti-table tfoot th {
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
    #mbti-table .btn {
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
