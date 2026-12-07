@extends('admin.layout.default')

@section('title', 'Pesan Kontak')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                 <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="mail"></i> Pesan Kontak</h4>
                    @if($unreadCount > 0)
                    <span class="badge bg-danger" style="font-size: 1rem; padding: 0.5rem 1rem;">
                        {{ $unreadCount }} Pesan Belum Dibaca
                    </span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="contactTable" class="table table-hover nowrap" style="width:100%">
                        <thead style="background: #f8f9fa;">
                           <tr>
                                <th>No</th>
                                <th>Status</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Subjek</th>
                                <th>Tanggal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contacts as $index => $contact)
                            <tr class="{{ $contact->status === 'unread' ? 'table-primary' : '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($contact->status === 'unread')
                                        <span class="badge bg-danger">Belum Dibaca</span>
                                    @elseif($contact->status === 'read')
                                        <span class="badge bg-warning">Sudah Dibaca</span>
                                    @else
                                        <span class="badge bg-success">Sudah Dibalas</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $contact->name }}</strong>
                                    @if($contact->status === 'unread')
                                        <i class="bi bi-circle-fill text-danger" style="font-size: 8px;"></i>
                                    @endif
                                </td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ Str::limit($contact->subject, 40) }}</td>
                                <td>{{ $contact->created_at->format('d M Y, H:i') }}</td>
                               
                                 <td>
                                    <div style="white-space: nowrap;">
                                        <a href="{{ route('admin.contact.show', $contact->id) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="deleteContact({{ $contact->id }}, '{{ $contact->name }}')">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $contact->id }}" action="{{ route('admin.contact.destroy', $contact->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i data-feather="inbox" style="width: 48px; height: 48px; opacity: 0.3;"></i>
                                    <p class="text-muted mt-2">Belum ada pesan masuk</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot style="background: #f8f9fa;">
                            <tr>
                                <th>No</th>
                                <th>Status</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Subjek</th>
                                <th>Tanggal</th>
                                <th class="text-center">Aksi</th>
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
        // Check if already initialized
        if (!$.fn.DataTable.isDataTable('#contactTable')) {
            $('#contactTable').DataTable({
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            scrollX: true,
            scrollCollapse: true,
            pageLength: 10,
            order: [[5, 'desc']],
            columnDefs: [
                { orderable: false, targets: [0, 6] },
                { className: "text-center", targets: [0, 1, 6] }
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
            $('#contactTable').on('draw.dt', function() {
                feather.replace();
            });
        }
    });

    // Delete confirmation
    function deleteContact(id) {
        Swal.fire({
            title: 'Hapus Pesan?',
            text: "Pesan yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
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
    #contactTable {
        font-size: 14px;
        background: white;
    }

    #contactTable thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
        white-space: nowrap;
    }

    #contactTable tbody td {
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    #contactTable tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    #contactTable tbody tr:hover {
        background-color: #f9fafb !important;
    }

    #contactTable tfoot th {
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
    #contactTable .btn {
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
