@extends('admin.layout.default')

@section('title', 'Testimonial Management - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
                    <h4 class="mb-0 text-white"><i data-feather="message-circle"></i> Manajemen Testimonial</h4>
                    <a href="{{ route('admin.testimonial.create') }}" class="btn btn-light mt-2 mt-md-0">
                        <i data-feather="plus"></i> Tambah Testimonial
                    </a>
                </div>
            </div>
            <div class="card-body" style="padding: 30px;">
                <div class="table-responsive">
                    <table id="testimonial-table" class="table table-hover nowrap" style="width:100%">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>User</th>
                                <th>Nama</th>
                                <th>Title</th>
                                <th>Rating</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($testimonials as $index => $testimonial)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($testimonial->user->image)
                                            <img src="{{ asset('storage/' . $testimonial->user->image) }}"
                                                 class="rounded-circle me-2"
                                                 style="width: 32px; height: 32px; object-fit: cover;"
                                                 alt="{{ $testimonial->user->name }}">
                                        @else
                                            <div class="rounded-circle bg-primary text-white me-2 d-flex align-items-center justify-content-center"
                                                 style="width: 32px; height: 32px; font-size: 14px;">
                                                {{ strtoupper(substr($testimonial->user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <span>{{ $testimonial->user->name }}</span>
                                    </div>
                                </td>
                                <td><strong>{{ $testimonial->name }}</strong></td>
                                <td>{{ $testimonial->title ?? '-' }}</td>
                                <td>
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testimonial->rating)
                                            <i class="bi bi-star-fill text-warning"></i>
                                        @else
                                            <i class="bi bi-star text-muted"></i>
                                        @endif
                                    @endfor
                                    <span class="badge bg-warning text-dark ms-1">{{ $testimonial->rating }}</span>
                                </td>
                                <td>{{ Str::limit($testimonial->message, 50) }}</td>
                                <td>
                                    @if($testimonial->is_approved)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Disetujui
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="bi bi-clock"></i> Pending
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $testimonial->created_at->format('d M Y') }}</td>
                                <td>
                                    <div style="white-space: nowrap;">
                                        @if(!$testimonial->is_approved)
                                            <form action="{{ route('admin.testimonial.approve', $testimonial) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                                    <i data-feather="check" style="width: 14px; height: 14px;"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.testimonial.reject', $testimonial) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning" title="Batalkan">
                                                    <i data-feather="x" style="width: 14px; height: 14px;"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.testimonial.show', $testimonial) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="{{ route('admin.testimonial.edit', $testimonial) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i data-feather="edit" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="deleteTestimonial({{ $testimonial->id }})">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $testimonial->id }}" action="{{ route('admin.testimonial.destroy', $testimonial) }}" method="POST" style="display: none;">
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
                                <th>User</th>
                                <th>Nama</th>
                                <th>Title</th>
                                <th>Rating</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Tanggal</th>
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
        if (!$.fn.DataTable.isDataTable('#testimonial-table')) {
            $('#testimonial-table').DataTable({
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                scrollX: true,
                scrollCollapse: true,
                pageLength: 10,
                order: [[7, 'desc']],
                columnDefs: [
                    { orderable: false, targets: 8 },
                    { className: "text-center", targets: [0, 4, 6, 8] }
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
                    emptyTable: "Tidak ada testimonial tersedia",
                    zeroRecords: "Tidak ada data yang cocok"
                }
            });

            // Re-init feather icons after table draw
            $('#testimonial-table').on('draw.dt', function() {
                feather.replace();
            });
        }
    });

    // Delete confirmation
    function deleteTestimonial(id) {
        Swal.fire({
            title: 'Hapus Testimonial?',
            text: 'Data yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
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
    #testimonial-table {
        font-size: 14px;
        background: white;
    }

    #testimonial-table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #testimonial-table tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #testimonial-table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #testimonial-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #testimonial-table tfoot th {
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
    #testimonial-table .btn {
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
