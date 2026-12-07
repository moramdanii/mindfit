@extends('admin.layout.default')

@section('title', 'Body Fat Categories - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="activity"></i> Kategori Body Fat</h4>
                    <a href="{{ route('admin.bodyfat-category.create') }}" class="btn btn-light btn-sm">
                        <i data-feather="plus"></i> Tambah Kategori
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="categoriesTable" class="table table-hover nowrap" style="width:100%">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Jenis Kelamin</th>
                                <th>Rentang (%)</th>
                                <th>Rekomendasi Olahraga</th>
                                <th>Rekomendasi Nutrisi</th>
                                <th>Urutan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $index => $category)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>
                                    @if($category->gender == 'M')
                                        <span class="badge" style="background: #3b82f6; color: white;">Laki-laki</span>
                                    @else
                                        <span class="badge" style="background: #ec4899; color: white;">Perempuan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($category->max_percentage)
                                        {{ number_format($category->min_percentage, 1) }}% - {{ number_format($category->max_percentage, 1) }}%
                                    @else
                                        &gt; {{ number_format($category->min_percentage, 1) }}%
                                    @endif
                                </td>
                                <td><div style="max-width: 250px; white-space: normal;">{{ Str::limit($category->exercise_recommendation, 60) }}</div></td>
                                <td><div style="max-width: 250px; white-space: normal;">{{ Str::limit($category->nutrition_recommendation ?? '-', 60) }}</div></td>
                                <td class="text-center">{{ $category->order }}</td>
                                <td>
                                    <div style="white-space: nowrap;">
                                        <a href="{{ route('admin.bodyfat-category.show', $category->id) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="{{ route('admin.bodyfat-category.edit', $category->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i data-feather="edit" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}')">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $category->id }}" action="{{ route('admin.bodyfat-category.destroy', $category->id) }}" method="POST" style="display: none;">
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
                                <th>Nama Kategori</th>
                                <th>Jenis Kelamin</th>
                                <th>Rentang (%)</th>
                                <th>Rekomendasi Olahraga</th>
                                <th>Rekomendasi Nutrisi</th>
                                <th>Urutan</th>
                                <th>Aksi</th>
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
        if (!$.fn.DataTable.isDataTable('#categoriesTable')) {
            $('#categoriesTable').DataTable({
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            scrollX: true,
            scrollCollapse: true,
            pageLength: 10,
            order: [[6, 'asc'], [2, 'asc']], // Sort by order and gender
            columnDefs: [
                { orderable: false, targets: 7 },
                { className: "text-center", targets: [0, 6, 7] }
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
        $('#categoriesTable').on('draw.dt', function() {
            feather.replace();
        });
        }
    });

    function deleteCategory(id, name) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            html: "Hapus kategori <strong>" + name + "</strong>?<br><small>Ini akan mengatur category_id menjadi NULL untuk semua tes body fat terkait.</small>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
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
    #categoriesTable {
        font-size: 14px;
        background: white;
    }

    #categoriesTable thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #categoriesTable tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #categoriesTable tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #categoriesTable tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #categoriesTable tfoot th {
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
    #categoriesTable .btn {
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
