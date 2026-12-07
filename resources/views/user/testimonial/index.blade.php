@extends('user.layout.default')

@section('title', 'Testimonial - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Form Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #6fa8ff; border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <h4 class="mb-0 text-white"><i data-feather="message-square"></i> {{ $testimonial ? 'Edit Testimonial' : 'Kirim Testimonial' }}</h4>
            </div>
            <div class="card-body p-4">
                @if(!$testimonial)
                    <div class="alert alert-primary d-flex align-items-center mb-4" role="alert">
                        <i data-feather="message-circle" class="me-2"></i>
                        <div>
                            Bagikan pengalaman Anda menggunakan MindFit! Testimonial Anda akan ditinjau oleh admin sebelum ditampilkan di website.
                        </div>
                    </div>
                @endif

                <form action="{{ route('user.testimonial.store') }}" method="POST" id="testimonial-form" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-bold">Judul / Posisi <small class="text-muted">(Opsional)</small></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title"
                                       placeholder="Contoh: Mahasiswa, Profesional, dsb"
                                       value="{{ old('title', $testimonial->title ?? '') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Judul atau posisi Anda (opsional)</small>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label fw-bold">Pesan / Testimonial <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('message') is-invalid @enderror"
                                          id="message" name="message" rows="6"
                                          placeholder="Tuliskan pengalaman dan kesan Anda menggunakan MindFit..."
                                          maxlength="500"
                                          required>{{ old('message', $testimonial->message ?? '') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Minimal 10 karakter</small>
                                    <small class="text-muted"><span id="charCount">{{ old('message', $testimonial->message ?? '') ? strlen(old('message', $testimonial->message ?? '')) : 0 }}</span>/500</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="rating" class="form-label fw-bold">Rating <span class="text-danger">*</span></label>
                                <div class="rating-options">
                                    @for($i = 1; $i <= 5; $i++)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating{{ $i }}"
                                                   value="{{ $i }}" {{ old('rating', $testimonial->rating ?? '') == $i ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="rating{{ $i }}">
                                                {{ $i }}
                                            </label>
                                        </div>
                                    @endfor
                                </div>
                                @error('rating')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Pilih rating dari 1 hingga 5 (1: Sangat Buruk, 5: Sangat Baik)</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Foto Testimonial</label>
                                <div class="text-center">
                                    <div class="position-relative d-inline-block">
                                        @php
                                            $currentImage = $testimonial->image ?? $user->profile_image;
                                        @endphp
                                        @if($currentImage)
                                            <img src="{{ asset('storage/' . $currentImage) }}?v={{ time() }}"
                                                 alt="Testimonial"
                                                 id="imagePreview"
                                                 class="img-thumbnail rounded-circle"
                                                 style="width: 150px; height: 150px; object-fit: cover; cursor: pointer;"
                                                 onclick="document.getElementById('imageInput').click()">
                                        @else
                                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
                                                 id="imagePreview"
                                                 style="width: 150px; height: 150px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 60px; font-weight: bold; cursor: pointer;"
                                                 onclick="document.getElementById('imageInput').click()">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="position-absolute bottom-0 end-0" style="transform: translate(-10px, -10px);">
                                            <button type="button" class="btn btn-primary btn-sm rounded-circle"
                                                    style="width: 40px; height: 40px; padding: 0;"
                                                    onclick="document.getElementById('imageInput').click()">
                                                <i data-feather="camera" style="width: 20px; height: 20px;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <input type="file" id="imageInput" name="image" accept="image/*" class="d-none" onchange="previewImage(event)">
                                    @error('image')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-3">Klik foto untuk mengubah. <br>Maksimal 2MB (JPG, PNG)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-4">
                        <button type="submit" class="btn btn-primary" id="submit-btn" style="background: #6fa8ff; color:#ffffff">
                            <i data-feather="send"></i> {{ $testimonial ? 'Perbarui' : 'Kirim' }} Testimonial
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table (Only show if testimonial exists) -->
        @if($testimonial)
            <div class="card mt-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                <div class="card-header" style="background: #6fa8ff; border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-white"><i data-feather="list"></i> Testimonial Anda</h4>
                        <div class="d-flex align-items-center gap-2">
                            @if($testimonial->is_approved)
                                <span class="badge bg-success">
                                    <i data-feather="check-circle" style="width: 14px; height: 14px;"></i> Disetujui
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    <i data-feather="clock" style="width: 14px; height: 14px;"></i> Menunggu Persetujuan
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover" style="width:100%">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>Judul</th>
                                    <th>Pesan</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $testimonial->title ?? '-' }}</td>
                                    <td>{{ Str::limit($testimonial->message, 80) }}</td>
                                    <td>
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $testimonial->rating)
                                                <i data-feather="star" style="width: 16px; height: 16px; fill: #fbbf24; stroke: #fbbf24;"></i>
                                            @else
                                                <i data-feather="star" style="width: 16px; height: 16px; stroke: #ddd;"></i>
                                            @endif
                                        @endfor
                                        <span class="badge bg-warning text-dark ms-1">{{ $testimonial->rating }}/5</span>
                                    </td>
                                    <td>
                                        @if($testimonial->is_approved)
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $testimonial->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div style="white-space: nowrap;">
                                            <button type="button" class="btn btn-sm btn-primary" title="Edit Rating" data-bs-toggle="modal" data-bs-target="#editRatingModal">
                                                <i data-feather="edit-2" style="width: 14px; height: 14px;"></i> Rating
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="deleteTestimonial()">
                                                <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info d-flex align-items-center mt-3" role="alert">
                        <i data-feather="info" class="me-2"></i>
                        <div>
                            <small>
                                @if($testimonial->is_approved)
                                    Testimonial Anda telah disetujui dan ditampilkan di website. Jika Anda mengedit, status akan kembali ke "Menunggu Persetujuan".
                                @else
                                    Testimonial Anda sedang ditinjau oleh admin. Anda masih bisa mengedit testimonial Anda.
                                @endif
                            </small>
                        </div>
                    </div>

                    <form id="delete-form" action="{{ route('user.testimonial.destroy') }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>

            <!-- Edit Rating Modal -->
            <div class="modal fade" id="editRatingModal" tabindex="-1" aria-labelledby="editRatingModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                            <h5 class="modal-title" id="editRatingModalLabel"><i data-feather="edit-2"></i> Edit Rating</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('user.testimonial.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="title" value="{{ $testimonial->title }}">
                            <input type="hidden" name="message" value="{{ $testimonial->message }}">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Pilih Rating Baru <span class="text-danger">*</span></label>
                                    <div class="rating-options-modal">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="rating" id="rating_modal_{{ $i }}"
                                                       value="{{ $i }}" {{ $testimonial->rating == $i ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="rating_modal_{{ $i }}">
                                                    <span class="rating-label">{{ $i }}</span>
                                                    @for($j = 1; $j <= $i; $j++)
                                                        <i data-feather="star" style="width: 16px; height: 16px; fill: #fbbf24; stroke: #fbbf24;"></i>
                                                    @endfor
                                                    <span class="text-muted ms-2">
                                                        @if($i == 1) Sangat Buruk
                                                        @elseif($i == 2) Buruk
                                                        @elseif($i == 3) Cukup
                                                        @elseif($i == 4) Baik
                                                        @else Sangat Baik
                                                        @endif
                                                    </span>
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                                <div class="alert alert-info">
                                    <small><i data-feather="info" style="width: 14px; height: 14px;"></i> Mengubah rating akan mengatur status testimonial kembali ke "Menunggu Persetujuan".</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    // Character counter for message
    document.addEventListener('DOMContentLoaded', function() {
        const messageTextarea = document.getElementById('message');
        const charCount = document.getElementById('charCount');

        if (messageTextarea && charCount) {
            messageTextarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
        }
    });

    // Image preview function
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imagePreview = document.getElementById('imagePreview');

                // Replace with new image
                if (imagePreview.tagName === 'IMG') {
                    imagePreview.src = e.target.result;
                } else {
                    // Replace div with img
                    const newImg = document.createElement('img');
                    newImg.id = 'imagePreview';
                    newImg.src = e.target.result;
                    newImg.alt = 'Preview';
                    newImg.className = 'img-thumbnail rounded-circle';
                    newImg.style.cssText = 'width: 150px; height: 150px; object-fit: cover; cursor: pointer;';
                    newImg.onclick = function() { document.getElementById('imageInput').click(); };
                    imagePreview.replaceWith(newImg);
                }
                feather.replace();
            }
            reader.readAsDataURL(file);
        }
    }

    // Delete confirmation
    function deleteTestimonial() {
        Swal.fire({
            title: 'Hapus Testimonial?',
            text: 'Apakah Anda yakin ingin menghapus testimonial Anda? Tindakan ini tidak dapat dibatalkan.',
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

    // Re-render feather icons after modal opens
    var editRatingModal = document.getElementById('editRatingModal');
    if (editRatingModal) {
        editRatingModal.addEventListener('shown.bs.modal', function () {
            feather.replace();
        });
    }
</script>

<style>
    .btn {
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    transition: all 0.3s ease;
    }
    .btn:hover {
    box-shadow: 0 5px 15px rgba(125, 171, 255, 0.3);
    transform: translateY(-2px);
    }
    .rating-options {
        display: flex;
        gap: 15px;
        margin-top: 8px;
    }

    .rating-options .form-check-inline {
        margin-right: 0;
    }

    .rating-options .form-check-input {
        cursor: pointer;
        width: 20px;
        height: 20px;
    }

    .rating-options .form-check-label {
        cursor: pointer;
        font-weight: 600;
        font-size: 16px;
        margin-left: 5px;
    }

    .rating-options-modal .form-check {
        padding: 12px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        margin-bottom: 10px;
        transition: all 0.2s;
    }

    .rating-options-modal .form-check:hover {
        background-color: #f9fafb;
        border-color: #667eea;
    }

    .rating-options-modal .form-check-input:checked + .form-check-label {
        font-weight: 600;
    }

    .rating-options-modal .form-check-input:checked ~ * {
        color: #667eea;
    }

    .rating-options-modal .form-check {
        cursor: pointer;
    }

    .rating-label {
        display: inline-block;
        width: 30px;
        font-weight: bold;
        font-size: 18px;
    }

    /* Table styling */
    .table {
        font-size: 14px;
    }

    .table thead th {
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    .table tbody tr {
        background: white;
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: #f9fafb !important;
    }
</style>
@endsection
