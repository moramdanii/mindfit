@extends('admin.layout.default')

@section('title', 'Detail Testimonial - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="eye"></i> Detail Testimonial</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.testimonial.index') }}" class="btn btn-light btn-sm">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('admin.testimonial.edit', $testimonial->id) }}" class="btn btn-light btn-sm">
                            <i data-feather="edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteTestimonial()">
                            <i data-feather="trash-2"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Testimonial Content -->
            <div class="col-md-8">
                <!-- Status Card -->
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: {{ $testimonial->is_approved ? 'linear-gradient(135deg, #10b981, #059669)' : 'linear-gradient(135deg, #f59e0b, #d97706)' }}; border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white">
                            <i data-feather="{{ $testimonial->is_approved ? 'check-circle' : 'clock' }}"></i>
                            Status: {{ $testimonial->is_approved ? 'Disetujui' : 'Menunggu Persetujuan' }}
                        </h5>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        @if($testimonial->is_approved)
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Disetujui oleh:</small><br>
                                    <strong>{{ $testimonial->approver->name ?? 'N/A' }}</strong>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Tanggal disetujui:</small><br>
                                    <strong>{{ $testimonial->approved_at->format('d M Y H:i') }}</strong>
                                </div>
                            </div>
                            <div class="mt-3">
                                <form action="{{ route('admin.testimonial.reject', $testimonial->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm">
                                        <i data-feather="x-circle"></i> Batalkan Persetujuan
                                    </button>
                                </form>
                            </div>
                        @else
                            <p class="text-muted mb-3">Testimonial ini belum disetujui dan tidak akan ditampilkan di website.</p>
                            <form action="{{ route('admin.testimonial.approve', $testimonial->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i data-feather="check-circle"></i> Setujui Testimonial
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Content Card -->
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="message-circle"></i> Isi Testimonial</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <div class="mb-3">
                            <small class="text-muted">Rating:</small>
                            <div class="mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $testimonial->rating)
                                        <i class="bi bi-star-fill" style="color: #fbbf24; font-size: 24px;"></i>
                                    @else
                                        <i class="bi bi-star" style="color: #ddd; font-size: 24px;"></i>
                                    @endif
                                @endfor
                                <span class="badge {{ $testimonial->rating <= 2 ? 'bg-danger' : ($testimonial->rating == 3 ? 'bg-warning text-dark' : 'bg-success') }} ms-2">
                                    {{ $testimonial->rating }}/5
                                </span>
                            </div>
                        </div>

                        @if($testimonial->title)
                            <div class="mb-3">
                                <small class="text-muted">Judul / Posisi:</small><br>
                                <h6 class="mb-0">{{ $testimonial->title }}</h6>
                            </div>
                        @endif

                        <div class="mb-0">
                            <small class="text-muted">Pesan Testimonial:</small>
                            <div class="mt-2 p-3 bg-light rounded" style="font-size: 15px; line-height: 1.7;">
                                "{{ $testimonial->message }}"
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metadata Card -->
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #fa709a, #fee140); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="info"></i> Informasi Tambahan</h5>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Dibuat oleh:</small><br>
                                <strong>{{ $testimonial->user->name ?? 'N/A' }}</strong><br>
                                <small class="text-muted">({{ $testimonial->user->email ?? 'N/A' }})</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Tanggal dibuat:</small><br>
                                <strong>{{ $testimonial->created_at->format('d M Y H:i') }}</strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Terakhir diubah:</small><br>
                                <strong>{{ $testimonial->updated_at->format('d M Y H:i') }}</strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">ID Testimonial:</small><br>
                                <strong>#{{ $testimonial->id }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: User Info -->
            <div class="col-md-4">
                <!-- User Profile Card -->
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="user"></i> Profil Pengguna</h5>
                    </div>
                    <div class="card-body text-center" style="padding: 25px;">
                        @if($testimonial->image)
                            <img src="{{ asset('storage/' . $testimonial->image) }}"
                                 alt="{{ $testimonial->name }}"
                                 class="img-thumbnail rounded-circle mb-3"
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                                 style="width: 150px; height: 150px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 60px; font-weight: bold;">
                                {{ substr($testimonial->name, 0, 1) }}
                            </div>
                        @endif

                        <h4 class="mb-1">{{ $testimonial->name }}</h4>
                        @if($testimonial->title)
                            <p class="text-muted mb-2">{{ $testimonial->title }}</p>
                        @endif

                        @if($testimonial->email)
                            <div class="mt-3">
                                <small class="text-muted">Email:</small><br>
                                <a href="mailto:{{ $testimonial->email }}" class="text-decoration-none">
                                    {{ $testimonial->email }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions Card -->
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="zap"></i> Aksi Cepat</h5>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.testimonial.edit', $testimonial->id) }}" class="btn btn-primary">
                                <i data-feather="edit"></i> Edit Testimonial
                            </a>

                            @if($testimonial->is_approved)
                                <form action="{{ route('admin.testimonial.reject', $testimonial->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i data-feather="x-circle"></i> Batalkan Persetujuan
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.testimonial.approve', $testimonial->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i data-feather="check-circle"></i> Setujui
                                    </button>
                                </form>
                            @endif

                            <button type="button" class="btn btn-danger" onclick="deleteTestimonial()">
                                <i data-feather="trash-2"></i> Hapus Testimonial
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form id="delete-form" action="{{ route('admin.testimonial.destroy', $testimonial->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<script>
    function deleteTestimonial() {
        Swal.fire({
            title: 'Hapus Testimonial?',
            text: "Apakah Anda yakin ingin menghapus testimonial dari '{{ $testimonial->name }}'? Tindakan ini tidak dapat dibatalkan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form').submit();
            }
        });
    }
</script>
@endsection
