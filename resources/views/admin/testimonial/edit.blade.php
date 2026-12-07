@extends('admin.layout.default')

@section('title', 'Edit Testimonial - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="edit"></i> Edit Testimonial</h4>
                    <a href="{{ route('admin.testimonial.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.testimonial.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" id="testimonial-form">
            @csrf
            @method('PUT')

            <!-- Status Info Alert -->
            <div class="alert {{ $testimonial->is_approved ? 'alert-success' : 'alert-warning' }}" style="border-radius: 10px; border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                <div class="d-flex align-items-start">
                    <i data-feather="{{ $testimonial->is_approved ? 'check-circle' : 'clock' }}" style="width: 20px; height: 20px; margin-right: 10px; flex-shrink: 0; margin-top: 3px;"></i>
                    <div>
                        <strong>Status: {{ $testimonial->is_approved ? 'Disetujui' : 'Menunggu Persetujuan' }}</strong><br>
                        <small>
                            @if($testimonial->is_approved)
                                Disetujui oleh: <strong>{{ $testimonial->approver->name ?? 'N/A' }}</strong> pada {{ $testimonial->approved_at->format('d M Y H:i') }}
                            @else
                                Testimonial ini belum disetujui. Gunakan tombol "Setujui" di halaman index untuk menyetujuinya.
                            @endif
                        </small>
                    </div>
                </div>
            </div>

            <!-- Main Info Card -->
            <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; padding: 15px 20px;">
                    <h5 class="mb-0 text-white"><i data-feather="edit-3"></i> Informasi Testimonial</h5>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $testimonial->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Nama orang yang memberikan testimonial</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $testimonial->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Opsional - Email tidak akan ditampilkan di website</small>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="title" class="form-label">Judul / Posisi</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title', $testimonial->title) }}"
                                   placeholder="Contoh: Mahasiswa Psikologi, Profesional, dsb">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Judul atau posisi pemberi testimonial (opsional)</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="rating" class="form-label">Rating <span class="text-danger">*</span></label>
                            <div class="rating-options">
                                @for($i = 1; $i <= 5; $i++)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" id="rating{{ $i }}"
                                               value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="rating{{ $i }}">
                                            {{ $i }}
                                        </label>
                                    </div>
                                @endfor
                            </div>
                            @error('rating')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">1: Sangat Buruk, 5: Sangat Baik</small>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="message" class="form-label">Pesan Testimonial <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror"
                                      id="message" name="message" rows="6" required
                                      placeholder="Tuliskan testimonial atau pengalaman pengguna...">{{ old('message', $testimonial->message) }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pesan testimonial yang akan ditampilkan</small>
                        </div>

                        <div class="col-md-12">
                            <div class="alert alert-light border">
                                <div class="row">
                                    <div class="col-md-4">
                                        <small class="text-muted">Dibuat oleh:</small><br>
                                        <strong>{{ $testimonial->user->name ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Tanggal dibuat:</small><br>
                                        <strong>{{ $testimonial->created_at->format('d M Y H:i') }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Terakhir diubah:</small><br>
                                        <strong>{{ $testimonial->updated_at->format('d M Y H:i') }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image Upload Card -->
            <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; padding: 15px 20px;">
                    <h5 class="mb-0 text-white"><i data-feather="image"></i> Foto Testimonial</h5>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="image" class="form-label">Upload Foto Baru</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB). Kosongkan jika tidak ingin mengubah foto.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Preview</label>
                            <div class="text-center">
                                @if($testimonial->image)
                                    <img src="{{ asset('storage/' . $testimonial->image) }}"
                                         alt="Current Image"
                                         id="image-preview"
                                         class="img-thumbnail rounded-circle"
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
                                         id="image-preview"
                                         style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 48px; font-weight: bold;">
                                        {{ substr($testimonial->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                <div class="card-body" style="padding: 20px;">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.testimonial.index') }}" class="btn btn-secondary">
                            <i data-feather="x"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary" id="submit-btn">
                            <i data-feather="save"></i> Update Testimonial
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>

    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').outerHTML =
                    '<img src="' + e.target.result + '" alt="Preview" id="image-preview" class="img-thumbnail rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">';
            }
            reader.readAsDataURL(file);
        }
    });

    // Form validation handled by HTML5 required attribute
</script>

<style>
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

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
</style>
@endsection
