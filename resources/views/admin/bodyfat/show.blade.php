@extends('admin.layout.default')

@section('title', 'Detail Body Fat Test - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="eye"></i> Detail Body Fat Test</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.bodyfat-results.index') }}" class="btn btn-light btn-sm">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteTest()">
                            <i data-feather="trash-2"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- User Info -->
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="user"></i> Informasi User</h5>
                    </div>
                    <div class="card-body text-center" style="padding: 25px;">
                        @if($bodyFatTest->user->profile_image)
                            <img src="{{ asset('storage/' . $bodyFatTest->user->profile_image) }}"
                                 class="rounded-circle mb-3"
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                                 style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 48px; font-weight: bold;">
                                {{ substr($bodyFatTest->user->name, 0, 1) }}
                            </div>
                        @endif

                        <h5>{{ $bodyFatTest->user->name }}</h5>
                        <p class="text-muted mb-2">{{ $bodyFatTest->user->email }}</p>
                        <span class="badge {{ $bodyFatTest->user->gender === 'M' ? 'bg-primary' : 'bg-danger' }}">
                            {{ $bodyFatTest->user->gender === 'M' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Test Data -->
            <div class="col-md-8 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="clipboard"></i> Data Test</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small mb-1">Berat Badan</label>
                                <h4 class="mb-0">{{ $bodyFatTest->weight }} kg</h4>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small mb-1">Tinggi Badan</label>
                                <h4 class="mb-0">{{ $bodyFatTest->height }} cm</h4>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small mb-1">Usia</label>
                                <h4 class="mb-0">{{ $bodyFatTest->age }} tahun</h4>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small mb-1">Tanggal Test</label>
                                <h4 class="mb-0" style="font-size: 18px;">{{ $bodyFatTest->created_at->format('d M Y H:i') }}</h4>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-2">BMI</label>
                                <h2 class="mb-0" style="color: #667eea; font-weight: bold;">{{ $bodyFatTest->bmi }}</h2>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-2">Body Fat %</label>
                                <h2 class="mb-0" style="color: #764ba2; font-weight: bold;">{{ $bodyFatTest->body_fat_percentage }}%</h2>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-2">Kategori</label>
                                @php
                                    $badgeClass = match($bodyFatTest->category) {
                                        'Kurang Lemak' => 'bg-danger',
                                        'Normal' => 'bg-success',
                                        'Berlebih' => 'bg-warning text-dark',
                                        'Obesitas' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <h4><span class="badge {{ $badgeClass }}" style="padding: 10px 20px;">{{ $bodyFatTest->category }}</span></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exercise Recommendation -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #fa709a, #fee140); border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                <h5 class="mb-0 text-white"><i data-feather="heart"></i> Rekomendasi Olahraga</h5>
            </div>
            <div class="card-body" style="padding: 25px;">
                <div class="alert alert-info mb-0" style="border-radius: 10px; border: none; box-shadow: 0 3px 10px rgba(59, 130, 246, 0.2);">
                    <div class="d-flex align-items-start">
                        <i data-feather="info" style="width: 24px; height: 24px; margin-right: 15px; flex-shrink: 0; margin-top: 3px;"></i>
                        <div style="font-size: 16px; line-height: 1.8;">
                            {{ $bodyFatTest->exercise_recommendation }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Delete Form (hidden) -->
<form id="delete-form" action="{{ route('admin.bodyfat-results.destroy', $bodyFatTest->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
    feather.replace();

    function deleteTest() {
        Swal.fire({
            title: 'Hapus Data Body Fat Test?',
            html: `Data test dari user <strong>{{ $bodyFatTest->user->name }}</strong> akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form').submit();
            }
        });
    }
</script>
@endsection
