@extends('admin.layout.default')

@section('title', 'Kelola Tips Kesehatan')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">

        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="lightbulb"></i> Kelola Tips Kesehatan</h4>
                    <a href="{{ route('admin.period.tips.create') }}" class="btn btn-light btn-sm">
                        <i data-feather="plus"></i> Tambah Tips
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                @if($tips->count() > 0)
                    <div class="table-responsive">
                        <table id="tips-table" class="table table-hover nowrap" style="width:100%">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th>Urutan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tips as $index => $tip)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $tip->title }}</strong></td>
                                    <td>
                                        <span class="badge" style="background: #3b82f6; color: white;">
                                            {{ str_replace('_', ' ', ucwords($tip->category)) }}
                                        </span>
                                    </td>
                                    <td><div style="max-width: 300px; white-space: normal;">{{ \Str::limit($tip->description, 100) }}</div></td>
                                    <td>
                                        <form action="{{ route('admin.period.tips.toggle', $tip->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm" style="background: {{ $tip->is_active ? '#22c55e' : '#94a3b8' }}; color: white; border: none;">
                                                @if($tip->is_active)
                                                    <i data-feather="check-circle" style="width: 14px; height: 14px;"></i> Aktif
                                                @else
                                                    <i data-feather="x-circle" style="width: 14px; height: 14px;"></i> Nonaktif
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td>{{ $tip->order }}</td>
                                    <td>
                                        <div style="white-space: nowrap;">
                                            <a href="{{ route('admin.period.tips.edit', $tip->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                <i data-feather="edit" style="width: 14px; height: 14px;"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="deleteTip({{ $tip->id }}, @json($tip->title))">
                                                <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $tip->id }}" action="{{ route('admin.period.tips.destroy', $tip->id) }}" method="POST" style="display: none;">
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
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th>Urutan</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i data-feather="inbox" style="width: 64px; height: 64px; color: #cbd5e1; margin-bottom: 16px;"></i>
                        <p class="text-muted">Belum ada tips. Silakan tambahkan tips baru.</p>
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
        if (!$.fn.DataTable.isDataTable('#tips-table')) {
            $('#tips-table').DataTable({
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                scrollX: true,
                scrollCollapse: true,
                pageLength: 10,
                order: [[5, 'asc'], [2, 'asc']],
                columnDefs: [
                    { orderable: false, targets: 6 },
                    { className: "text-center", targets: [0, 2, 4, 5, 6] }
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
            $('#tips-table').on('draw.dt', function() {
                feather.replace();
            });
        }
    });

    // Delete confirmation
    function deleteTip(id, name) {
        Swal.fire({
            title: 'Hapus Tips?',
            text: "Apakah Anda yakin ingin menghapus tips '" + name + "'?",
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
    #tips-table {
        font-size: 14px;
        background: white;
    }

    #tips-table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #tips-table tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #tips-table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #tips-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #tips-table tfoot th {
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
    #tips-table .btn {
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
