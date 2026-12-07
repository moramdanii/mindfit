@extends('admin.layout.default')

@section('title', 'Profile - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08);">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 0;">
                <h4 class="mb-0 text-white"><i data-feather="user"></i> Profil Admin</h4>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <!-- Profile Info Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card" style="border: none; background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border-radius: 15px;">
                            <div class="card-body text-center p-4">
                                <form action="{{ route('admin.profile.image') }}" method="POST" enctype="multipart/form-data" id="profile-image-form">
                                    @csrf

                                    <div style="position: relative; display: inline-block; margin-bottom: 20px;">
                                        @if($user->image)
                                            <img id="profile-preview" src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4); display: block;">
                                        @else
                                            <div id="profile-preview" style="width: 120px; height: 120px; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; font-weight: 700; box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4);">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <label for="profile-image-input" style="position: absolute; bottom: 0; right: 0; background: linear-gradient(135deg, #ef4444, #dc2626); width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                            <i data-feather="camera" style="width: 18px; height: 18px; color: white;"></i>
                                        </label>
                                        <input type="file" id="profile-image-input" name="image" accept="image/*" style="display: none;">
                                    </div>
                                </form>

                                <h4 class="mb-2" style="font-weight: 700; color: #1f2937;">{{ $user->name }}</h4>
                                <p class="text-muted mb-1" style="font-size: 14px;"><i data-feather="at-sign" style="width: 16px;"></i> {{ $user->username }}</p>
                                <p class="text-muted mb-3" style="font-size: 14px;"><i data-feather="mail" style="width: 16px;"></i> {{ $user->email }}</p>

                                <!-- Stats -->
                                <div class="row text-center mt-3 pt-3" style="border-top: 2px solid #e5e7eb;">
                                    <div class="col-6">
                                        <div class="p-2">
                                            <i data-feather="users" style="width: 24px; height: 24px; color: #8b5cf6;"></i>
                                            <h5 class="mb-0 mt-2" style="font-weight: 700; color: #1f2937;">{{ \App\Models\User::where('role', 'user')->count() }}</h5>
                                            <small class="text-muted">Users</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2">
                                            <i data-feather="calendar" style="width: 24px; height: 24px; color: #3b82f6;"></i>
                                            <h6 class="mb-0 mt-2" style="font-weight: 700; color: #1f2937;">{{ \Carbon\Carbon::parse($user->created_at)->format('M Y') }}</h6>
                                            <small class="text-muted">Bergabung</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Form -->
                    <div class="col-md-8">
                        <!-- Edit Profile Tab -->
                        <ul class="nav nav-tabs mb-4" id="profileTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                                    <i data-feather="user" style="width: 18px; height: 18px;"></i> Edit Profile
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">
                                    <i data-feather="lock" style="width: 18px; height: 18px;"></i> Ubah Password
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="profileTabContent">
                            <!-- Profile Edit Form -->
                            <div class="tab-pane fade show active" id="profile" role="tabpanel">
                                <div class="card" style="border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.05); border-radius: 10px;">
                                    <div class="card-body p-4">
                                        <form action="{{ route('admin.profile.update') }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="username" class="form-label fw-semibold">Username</label>
                                            <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label fw-semibold">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="gender" class="form-label fw-semibold">Gender</label>
                                            <select class="form-select" id="gender" name="gender" required>
                                                <option value="M" {{ old('gender', $user->gender) == 'M' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="F" {{ old('gender', $user->gender) == 'F' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="birthdate" class="form-label fw-semibold">Tanggal Lahir</label>
                                            <input type="date" class="form-control" id="birthdate" name="birthdate" value="{{ old('birthdate', $user->birthdate) }}" required>
                                        </div>

                                                <div class="col-12 mt-3">
                                                    <button type="submit" class="btn btn-primary btn-lg profile-save-btn">
                                                        <i data-feather="save" style="width: 18px; height: 18px;"></i> Simpan Perubahan
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Password Change Form -->
                            <div class="tab-pane fade" id="password" role="tabpanel">
                                <div class="card" style="border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.05); border-radius: 10px;">
                                    <div class="card-body p-4">
                                        <form action="{{ route('admin.profile.password') }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="row">
                                        <div class="col-12 mb-3">
                                            <label for="current_password" class="form-label fw-semibold">Password Saat Ini</label>
                                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                                        </div>

                                        <div class="col-12 mb-3">
                                            <label for="password" class="form-label fw-semibold">Password Baru</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                            <small class="text-muted">Minimal 8 karakter</small>
                                        </div>

                                        <div class="col-12 mb-3">
                                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                        </div>

                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-danger btn-lg profile-password-btn">
                                                        <i data-feather="lock" style="width: 18px; height: 18px;"></i> Ubah Password
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.profile-save-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    transition: all 0.3s ease;
}
.profile-save-btn:hover {
    background: linear-gradient(135deg, #5568d3, #6a3f91);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    transform: translateY(-2px);
}
.profile-password-btn {
    background: #dc3545;
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    transition: all 0.3s ease;
}
.profile-password-btn:hover {
    background: #c82333;
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    transform: translateY(-2px);
}
</style>
<script>
    feather.replace();

    // Auto submit when image selected
    document.getElementById('profile-image-input').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(event) {
                var preview = document.getElementById('profile-preview');
                if (preview.tagName === 'IMG') {
                    preview.src = event.target.result;
                } else {
                    var newImg = document.createElement('img');
                    newImg.id = 'profile-preview';
                    newImg.src = event.target.result;
                    newImg.style.cssText = 'width: 120px; height: 120px; border-radius: 50%; object-fit: cover; box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4); display: block;';
                    preview.parentNode.replaceChild(newImg, preview);
                }
                feather.replace();
            };
            reader.readAsDataURL(e.target.files[0]);

            // Auto submit form
            document.getElementById('profile-image-form').submit();
        }
    });
</script>
@endsection
