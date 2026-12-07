@extends('admin.layout.default')

@section('title', 'Detail Pesan - ' . $contact->subject)

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="mb-3">
            <a href="{{ route('admin.contact.index') }}" class="btn btn-secondary">
                <i data-feather="arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="mail"></i> Detail Pesan Kontak</h4>
                    @if($contact->status === 'unread')
                        <span class="badge bg-danger" style="font-size: 0.9rem;">Belum Dibaca</span>
                    @elseif($contact->status === 'read')
                        <span class="badge bg-warning" style="font-size: 0.9rem;">Sudah Dibaca</span>
                    @else
                        <span class="badge bg-success" style="font-size: 0.9rem;">Sudah Dibalas</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <!-- Message Details -->
                    <div class="col-md-8">
                        <div class="mb-4">
                            <h4>{{ $contact->subject }}</h4>
                            <p class="text-muted mb-0">
                                <i data-feather="clock"></i> {{ $contact->created_at->format('d F Y, H:i') }} WIB
                            </p>
                        </div>

                        <div class="alert alert-light border">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Dari:</strong> {{ $contact->name }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ $contact->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    @if($contact->phone)
                                    <p class="mb-1"><strong>Telepon:</strong> {{ $contact->phone }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><strong>Pesan:</strong></label>
                            <div class="p-3 bg-light rounded">
                                <p class="mb-0" style="white-space: pre-line;">{{ $contact->message }}</p>
                            </div>
                        </div>

                        @if($contact->status === 'replied')
                        <div class="alert alert-success">
                            <h6><i data-feather="check-circle"></i> Balasan Anda:</h6>
                            <p class="mb-2" style="white-space: pre-line;">{{ $contact->admin_reply }}</p>
                            <small class="text-muted">
                                Dibalas oleh {{ $contact->admin->name ?? 'Admin' }} pada {{ $contact->replied_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                        @endif
                    </div>

                    <!-- Reply Form -->
                    <div class="col-md-4">
                        @if($contact->status !== 'replied')
                        <div class="card" style="border: 1px solid #e0e0e0;">
                            <div class="card-header" style="background: #f8f9fa;">
                                <h5 class="card-title mb-0">
                                    <i data-feather="send"></i> Balas Pesan
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <small>
                                        <strong>💡 Tips:</strong><br>
                                        Balasan akan dikirim langsung ke email <strong>{{ $contact->email }}</strong>
                                    </small>
                                </div>

                                <form action="{{ route('admin.contact.reply', $contact->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="reply" class="form-label">Tulis Balasan</label>
                                        <textarea name="reply"
                                                  id="reply"
                                                  class="form-control @error('reply') is-invalid @enderror"
                                                  rows="10"
                                                  required
                                                  placeholder="Tulis balasan Anda di sini..."></textarea>
                                        @error('reply')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">
                                        <i data-feather="send"></i> Kirim Balasan
                                    </button>
                                </form>
                            </div>
                        </div>
                        @else
                        <div class="card" style="border: 1px solid #e0e0e0;">
                            <div class="card-header" style="background: #f8f9fa;">
                                <h5 class="card-title mb-0">
                                    <i data-feather="info"></i> Informasi
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-success mb-0">
                                    <i data-feather="check-circle"></i>
                                    <strong>Pesan telah dibalas</strong><br>
                                    <small>Anda sudah membalas pesan ini pada {{ $contact->replied_at->format('d F Y') }}</small>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Quick Actions -->
                        <div class="card mt-3" style="border: 1px solid #e0e0e0;">
                            <div class="card-header" style="background: #f8f9fa;">
                                <h5 class="card-title mb-0">Aksi Cepat</h5>
                            </div>
                            <div class="card-body">
                                <a href="mailto:{{ $contact->email }}" class="btn btn-outline-primary w-100 mb-2">
                                    <i data-feather="mail"></i> Email Langsung
                                </a>
                                @if($contact->phone)
                                <a href="tel:{{ $contact->phone }}" class="btn btn-outline-success w-100 mb-2">
                                    <i data-feather="phone"></i> Telepon
                                </a>
                                @endif
                                <form action="{{ route('admin.contact.destroy', $contact->id) }}"
                                      method="POST"
                                      class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-outline-danger w-100 delete-btn">
                                        <i data-feather="trash-2"></i> Hapus Pesan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // SweetAlert for delete confirmation
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('.delete-form');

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
                form.submit();
            }
        });
    });
});
</script>
@endpush

@endsection
