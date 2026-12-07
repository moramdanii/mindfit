@extends('admin.layout.default')

@section('title', 'Edit User - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="edit"></i> Edit User: {{ $user->name }}</h4>
                    <a href="{{ route('admin.user.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <form id="user-edit-form" action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Info Card -->
            <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; padding: 15px 20px;">
                    <h5 class="mb-0 text-white"><i data-feather="user"></i> Informasi Dasar</h5>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                   id="username" name="username" value="{{ old('username', $user->username) }}" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                            <select class="form-control @error('gender') is-invalid @enderror"
                                    id="gender" name="gender" required>
                                <option value="">Pilih Gender</option>
                                <option value="M" {{ old('gender', $user->gender) == 'M' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="F" {{ old('gender', $user->gender) == 'F' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="birthdate" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('birthdate') is-invalid @enderror"
                                   id="birthdate" name="birthdate" value="{{ old('birthdate', $user->birthdate) }}" required>
                            @error('birthdate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-control @error('role') is-invalid @enderror"
                                    id="role" name="role" required>
                                <option value="">Pilih Role</option>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="free_tokens" class="form-label">Free Tokens</label>
                            <input type="number" class="form-control @error('free_tokens') is-invalid @enderror"
                                   id="free_tokens" name="free_tokens" value="{{ old('free_tokens', $user->free_tokens ?? 0) }}" min="0">
                            @error('free_tokens')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Verifikasi Email</label>
                            <div class="form-check" style="padding-top: 8px;">
                                <input class="form-check-input" type="checkbox" id="auto_verify" name="auto_verify" value="1"
                                       {{ old('auto_verify', $user->email_verified_at ? 1 : 0) ? 'checked' : '' }}>
                                <label class="form-check-label" for="auto_verify">
                                    Tandai sudah terverifikasi (skip email verifikasi)
                                </label>
                                <br><small class="text-muted">Centang jika ingin user bisa login tanpa verifikasi email</small>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Foto Profile</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                   id="image" name="image" accept="image/*" onchange="previewImage(event)">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB)</small>
                        </div>

                        @if($user->image)
                        <div class="col-12 mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div>
                                <img src="{{ asset('storage/' . $user->image) }}" alt="Current Image"
                                     style="max-width: 200px; max-height: 200px; border-radius: 10px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            </div>
                        </div>
                        @endif

                        <div class="col-12 mb-3" id="preview-container" style="display: none;">
                            <label class="form-label">Preview Foto Baru</label>
                            <div>
                                <img id="image-preview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 10px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password Card (Optional) -->
            <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; padding: 15px 20px;">
                    <h5 class="mb-0 text-white"><i data-feather="lock"></i> Ganti Password (Opsional)</h5>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <div class="alert alert-info" style="border-radius: 10px;">
                        <i data-feather="info"></i> Kosongkan jika tidak ingin mengubah password
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimal 8 karakter</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation">
                            <small class="text-muted">Masukkan password yang sama</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                <div class="card-body text-end" style="padding: 20px;">
                    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary me-2">
                        <i data-feather="x"></i> Batal
                    </a>
                    <button type="submit" class="btn text-white" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                        <i data-feather="save"></i> Update User
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    // Image preview
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('preview-container').style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('preview-container').style.display = 'none';
        }
    }
</script>
@endsection
