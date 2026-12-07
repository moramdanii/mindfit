@extends('user.layout.default')

@section('title', 'Test Body Fat - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <h4 class="mb-0 text-white"><i data-feather="activity"></i> Tes Persentase Lemak Tubuh</h4>
            </div>
        </div>

        <!-- Info Alert -->
        <div class="alert alert-info" style="background-color: #e8f1ff; border-left: 5px solid #6fa8ff; border-radius: 10px;border: none;box-shadow: 0 3px 10px rgba(111, 168, 255, 0.25);color: #1e40af;">
            <div class="d-flex align-items-start">
                <i data-feather="info" style="width: 20px; height: 20px; margin-right: 10px; flex-shrink: 0; margin-top: 3px;"></i>
                <div>
                    <strong>Informasi Tes Lemak Tubuh</strong><br>
                    <small>
                        Tes ini akan menghitung persentase lemak tubuh Anda berdasarkan BMI dan usia.
                        Tes ini menggunakan <strong>1 token</strong>. Token tersisa Anda: <strong class="text-primary">{{ $user->free_tokens }}</strong> token.
                    </small>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 15px 20px;">
                <h5 class="mb-0 text-white"><i data-feather="edit-3"></i> Masukan Data</h5>
            </div>
            <div class="card-body" style="padding: 30px;">
                <form action="{{ route('user.bodyfat.store') }}" method="POST" id="bodyfat-form">
                    @csrf

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="weight" class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('weight') is-invalid @enderror"
                                   id="weight"
                                   name="weight"
                                   value="{{ old('weight') }}"
                                   step="0.1"
                                   placeholder="Contoh: 65.5"
                                   required>
                            @error('weight')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="height" class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('height') is-invalid @enderror"
                                   id="height"
                                   name="height"
                                   value="{{ old('height') }}"
                                   step="0.1"
                                   placeholder="Contoh: 170"
                                   required>
                            @error('height')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="age" class="form-label">Usia (tahun) <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('age') is-invalid @enderror"
                                   id="age"
                                   name="age"
                                   value="{{ old('age') }}"
                                   placeholder="Contoh: 25"
                                   required>
                            @error('age')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-warning mb-3" style="background-color: #e8f1ff; border-left: 5px solid #6fa8ff; border-radius: 10px;border: none;box-shadow: 0 3px 10px rgba(111, 168, 255, 0.25);color: #1e40af;">
                        <div class="d-flex align-items-start">
                            <i data-feather="alert-triangle" style="width: 20px; height: 20px; margin-right: 10px; flex-shrink: 0; margin-top: 3px;"></i>
                            <div>
                                <small>
                                    <strong>Gender Anda:</strong> {{ $user->gender === 'M' ? 'Laki-laki' : 'Perempuan' }}<br>
                                    Rumus perhitungan akan disesuaikan dengan gender Anda.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn text-white" style="background: #6fa8ff; padding: 10px 30px;">
                            <i data-feather="send"></i> Mulai Tes (1 Token)
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Kategori -->
        <div class="row mt-4">
    <!-- Kategori Pria -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-header border-0 rounded-top-4 px-4 py-3"
                 style="background: linear-gradient(135deg, #6fa8ff, #4f8cff);">
                <div class="d-flex align-items-center gap-2 text-white">
                    <div class="icon-circle d-flex align-items-center justify-content-center"style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.25);">
                        <i data-feather="user" style="width:18px;height:18px;"></i>
                    </div>
                    <h6 class="mb-0 fw-semibold">Kategori Pria</h6>
                </div>
            </div>

            <div class="card-body px-4">
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3" style="font-size:15px;" >Kurang Lemak</span>
                        <span class="fw-medium">&lt; 10%</span>
                    </li>
                    <hr>
                    <li class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-success-subtle text-success rounded-pill px-3" style="font-size:15px;">Normal</span>
                        <span class="fw-medium">10.1% – 21%</span>
                    </li>
                    <hr>
                    <li class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3" style="font-size:15px;">Berlebih</span>
                        <span class="fw-medium">21.1% – 25%</span>
                    </li>
                    <hr>
                    <li class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3" style="font-size:15px;">Obesitas</span>
                        <span class="fw-medium">&gt; 25%</span>
                    </li>
                    <hr>
                </ul>
            </div>
        </div>
    </div>

    <!-- Kategori Wanita -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-header border-0 rounded-top-4 px-4 py-3"
                 style="background: linear-gradient(135deg, #ff6b6b, #ff4d4d);">
                <div class="d-flex align-items-center gap-2 text-white">
                    <div class="icon-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.25);">
                        <i data-feather="user" style="width:18px;height:18px;"></i>
                    </div>
                    <h6 class="mb-0 fw-semibold">Kategori Wanita</h6>
                </div>
            </div>

            <div class="card-body px-4">
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3" style="font-size:15px;">Kurang Lemak</span>
                        <span class="fw-medium">&lt; 21%</span>
                    </li>
                    <hr>
                    <li class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-success-subtle text-success rounded-pill px-3" style="font-size:15px;">Normal</span>
                        <span class="fw-medium">21.1% – 33%</span>
                    </li>
                    <hr>
                    <li class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3" style="font-size:15px;">Berlebih</span>
                        <span class="fw-medium">33.1% – 39%</span>
                    </li>
                    <hr>
                    <li class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3" style="font-size:15px;">Obesitas</span>
                        <span class="fw-medium">&gt; 39.1%</span>
                    </li>
                    <hr>
                </ul>
            </div>
        </div>
    </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    // Form validation
    document.getElementById('bodyfat-form').addEventListener('submit', function(e) {
        const weight = document.getElementById('weight').value;
        const height = document.getElementById('height').value;
        const age = document.getElementById('age').value;

        if (weight < 20 || weight > 300) {
            e.preventDefault();
            alert('Berat badan harus antara 20-300 kg');
            return false;
        }

        if (height < 100 || height > 250) {
            e.preventDefault();
            alert('Tinggi badan harus antara 100-250 cm');
            return false;
        }

        if (age < 10 || age > 120) {
            e.preventDefault();
            alert('Usia harus antara 10-120 tahun');
            return false;
        }
    });
</script>
<style>
        .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .btn:active {
        transform: translateY(-1px);
    }

    .rounded-4 {
    border-radius: 16px;
    }

    .icon-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.12);
    }


</style>
@endsection
