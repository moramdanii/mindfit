@extends('admin.layout.default')

@section('title', 'Detail User - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="user"></i> Detail User</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-light btn-sm">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-warning btn-sm">
                            <i data-feather="edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteUser()">
                            <i data-feather="trash-2"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <form id="delete-form" action="{{ route('admin.user.destroy', $user->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>

        <div class="row">
            <!-- Left Column -->
            <div class="col-md-4 mb-4">
                <!-- Profile Image Card -->
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header text-center" style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 30px; border: none;">
                        @if($user->image)
                            <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}"
                                 style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                        @else
                            <div style="width: 120px; height: 120px; border-radius: 50%; background: white; margin: 0 auto; display: flex; align-items: center; justify-content: center; border: 4px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                                <i data-feather="user" style="width: 60px; height: 60px; color: #667eea;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="card-body text-center" style="padding: 30px;">
                        <h4 class="mb-2">{{ $user->name }}</h4>
                        <p class="text-muted mb-1">@<strong>{{ $user->username }}</strong></p>
                        <span class="badge mt-2" style="background: {{ $user->role == 'admin' ? '#ef4444' : '#3b82f6' }}; color: white; font-size: 14px; padding: 6px 16px;">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>

                <!-- Basic Info Card -->
                <div class="card mt-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="info"></i> Info Dasar</h5>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="mb-3">
                            <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Gender</label>
                            <p class="mb-0"><strong>{{ $user->gender == 'M' ? 'Laki-laki' : 'Perempuan' }}</strong></p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Tanggal Lahir</label>
                            <p class="mb-0"><strong>{{ \Carbon\Carbon::parse($user->birthdate)->format('d F Y') }}</strong></p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Umur</label>
                            <p class="mb-0"><strong>{{ \Carbon\Carbon::parse($user->birthdate)->age }} tahun</strong></p>
                        </div>
                        <div class="mb-0">
                            <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Zodiak</label>
                            <p class="mb-0">
                                @php
                                    $birthdate = \Carbon\Carbon::parse($user->birthdate);
                                    $zodiac = \App\Models\Zodiac::getByBirthDate($birthdate->month, $birthdate->day);
                                @endphp
                                @if($zodiac)
                                    <strong>{{ $zodiac->symbol }} {{ $zodiac->name }}</strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tokens Card -->
                <div class="card mt-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #fbc2eb, #a6c1ee); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="zap"></i> Tokens</h5>
                    </div>
                    <div class="card-body text-center" style="padding: 30px;">
                        <div style="font-size: 48px; font-weight: bold; color: #667eea;">
                            {{ $user->free_tokens ?? 0 }}
                        </div>
                        <p class="text-muted mb-0">Free Tokens</p>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-8">
                <!-- Contact Info Card -->
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="mail"></i> Kontak & Akun</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Email</label>
                                <p class="mb-0"><strong>{{ $user->email }}</strong></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Status Email</label>
                                <p class="mb-0">
                                    @if($user->email_verified_at)
                                        <span class="badge" style="background: #10b981; color: white;">
                                            <i data-feather="check-circle" style="width: 12px; height: 12px;"></i> Verified
                                        </span>
                                        <br><small class="text-muted">{{ \Carbon\Carbon::parse($user->email_verified_at)->format('d M Y, H:i') }}</small>
                                    @else
                                        <span class="badge" style="background: #6b7280; color: white;">
                                            <i data-feather="x-circle" style="width: 12px; height: 12px;"></i> Not Verified
                                        </span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Bergabung Sejak</label>
                                <p class="mb-0"><strong>{{ \Carbon\Carbon::parse($user->created_at)->format('d F Y') }}</strong></p>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($user->created_at)->diffForHumans() }}</small>
                            </div>
                            <div class="col-md-6 mb-0">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Terakhir Update</label>
                                <p class="mb-0"><strong>{{ \Carbon\Carbon::parse($user->updated_at)->format('d F Y') }}</strong></p>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($user->updated_at)->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Activity Card -->
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #fa709a, #fee140); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="activity"></i> Aktivitas Akun</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <div class="row text-center">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div style="padding: 20px; background: #f8f9fa; border-radius: 10px;">
                                    <div style="font-size: 32px; font-weight: bold; color: #667eea;">
                                        {{ $user->created_at->diffInDays() }}
                                    </div>
                                    <p class="text-muted mb-0" style="font-size: 14px;">Hari Bergabung</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div style="padding: 20px; background: #f8f9fa; border-radius: 10px;">
                                    <div style="font-size: 32px; font-weight: bold; color: #667eea;">
                                        {{ $user->free_tokens ?? 0 }}
                                    </div>
                                    <p class="text-muted mb-0" style="font-size: 14px;">Total Tokens</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div style="padding: 20px; background: #f8f9fa; border-radius: 10px;">
                                    <div style="font-size: 32px; font-weight: bold; color: {{ $user->email_verified_at ? '#10b981' : '#ef4444' }};">
                                        <i data-feather="{{ $user->email_verified_at ? 'check-circle' : 'x-circle' }}" style="width: 32px; height: 32px;"></i>
                                    </div>
                                    <p class="text-muted mb-0" style="font-size: 14px;">Status Verifikasi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Info Card -->
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #a8edea, #fed6e3); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="database"></i> Informasi System</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">User ID</label>
                                <p class="mb-0"><code style="background: #f8f9fa; padding: 4px 8px; border-radius: 4px;">{{ $user->id }}</code></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Role</label>
                                <p class="mb-0">
                                    <span class="badge" style="background: {{ $user->role == 'admin' ? '#ef4444' : '#3b82f6' }}; color: white; font-size: 14px; padding: 6px 16px;">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-0">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Created At</label>
                                <p class="mb-0"><small class="text-muted">{{ $user->created_at }}</small></p>
                            </div>
                            <div class="col-md-6 mb-0">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Updated At</label>
                                <p class="mb-0"><small class="text-muted">{{ $user->updated_at }}</small></p>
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
<script>
    feather.replace();

    function deleteUser() {
        Swal.fire({
            title: 'Hapus User?',
            text: "Apakah Anda yakin ingin menghapus user '{{ $user->name }}'?",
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
