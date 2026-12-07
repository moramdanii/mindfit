@extends('user.layout.default')

@section('title', 'Hasil Test Body Fat - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="check-circle"></i> Hasil Test Body Fat</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Data Input -->
            <div class="col-md-6 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: #7bdaf7; border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="clipboard"></i> Data Input</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Berat Badan</strong></td>
                                <td>:</td>
                                <td>{{ $bodyFatTest->weight }} kg</td>
                            </tr>
                            <tr>
                                <td><strong>Tinggi Badan</strong></td>
                                <td>:</td>
                                <td>{{ $bodyFatTest->height }} cm</td>
                            </tr>
                            <tr>
                                <td><strong>Usia</strong></td>
                                <td>:</td>
                                <td>{{ $bodyFatTest->age }} tahun</td>
                            </tr>
                            <tr>
                                <td><strong>Gender</strong></td>
                                <td>:</td>
                                <td>{{ $bodyFatTest->user->gender === 'M' ? 'Laki-laki' : 'Perempuan' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Test</strong></td>
                                <td>:</td>
                                <td>{{ $bodyFatTest->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Hasil Perhitungan -->
            <div class="col-md-6 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: #7bdaf7; border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="activity"></i> Hasil Perhitungan</h5>
                    </div>
                    <div class="card-body text-center" style="padding: 25px;">
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">Body Mass Index (BMI)</h6>
                            <h2 class="mb-0" style="color: #6fa8ff; font-weight: bold;">{{ $bodyFatTest->bmi }}</h2>
                        </div>

                        {{-- <div class="mb-4">
                            <h6 class="text-muted mb-2">Persentase Lemak Tubuh</h6>
                            <h1 class="mb-0" style="color: #6fa8ff; font-weight: bold;">{{ $bodyFatTest->body_fat_percentage }}%</h1>
                        </div> --}}

                        <div>
                            @php
                                $badgeClass = match($bodyFatTest->category) {
                                    'Kurang Lemak' => 'bg-danger',
                                    'Normal' => 'bg-success',
                                    'Berlebih' => 'bg-warning',
                                    'Obesitas' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <h6 class="text-muted mb-2">Kategori</h6>
                            <h3><span class="badge {{ $badgeClass }}" style="padding: 10px 20px; font-size: 18px;">{{ $bodyFatTest->category }}</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekomendasi Olahraga -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #7bdaf7; border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                <h5 class="mb-0 text-white"><i data-feather="heart"></i> Rekomendasi Olahraga</h5>
            </div>
            <div class="card-body" style="padding: 25px;">
                <div class="alert alert-info" style="background-color: #e8f1ff; border-left: 5px solid #6fa8ff; border-radius: 10px;border: none;box-shadow: 0 3px 10px rgba(111, 168, 255, 0.25);color: #395dd3;">
                    <div class="d-flex align-items-start">
                        <i data-feather="info" style="width: 24px; height: 24px; margin-right: 15px; flex-shrink: 0; margin-top: 3px;"></i>
                        <div style="font-size: 16px; line-height: 1.8;">
                            {{ $bodyFatTest->exercise_recommendation }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekomendasi Nutrisi -->
        @if($bodyFatTest->nutrition_recommendation)
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #7bdaf7; border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                <h5 class="mb-0 text-white"><i data-feather="coffee"></i> Rekomendasi Nutrisi</h5>
            </div>
            <div class="card-body" style="padding: 25px;">
                <div class="alert alert-success" style="background-color: #e8f1ff; border-left: 5px solid #6fa8ff; border-radius: 10px;border: none;box-shadow: 0 3px 10px rgba(111, 168, 255, 0.25);color: #395dd3">
                    <div class="d-flex align-items-start">
                        <i data-feather="check-circle" style="width: 24px; height: 24px; margin-right: 15px; flex-shrink: 0; margin-top: 3px;"></i>
                        <div style="font-size: 16px; line-height: 1.8;">
                            {{ $bodyFatTest->nutrition_recommendation }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Catatan -->
        <div class="card" style="
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
">
    <div class="card-body" style="padding: 30px;">
        <div style="
            background: #fff7ed;
            border-radius: 14px;
            padding: 20px 24px;
            display: flex;
            gap: 14px;
            align-items: flex-start;
        ">
            <div style="
                width: 36px;
                height: 36px;
                border-radius: 50%;
                background: #ffedd5;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            ">
                <i data-feather="alert-circle" style="color: #ea580c;"></i>
            </div>

            <div>
                <div style="
                    font-weight: 600;
                    color: #9a3412;
                    margin-bottom: 6px;
                    font-size: 15px;
                ">
                    Catatan
                </div>
                <div style="
                    color: #7c2d12;
                    font-size: 14px;
                    line-height: 1.6;
                ">
                    Hasil ini merupakan estimasi berdasarkan rumus standar.
                    Untuk hasil yang lebih akurat dan program olahraga yang sesuai,
                    disarankan berkonsultasi dengan ahli kesehatan atau personal trainer.
                </div>
            </div>
        </div>
    </div>
</div>


        <!-- Action Buttons -->
        <div class="text-center mt-4 mb-3">
            <a href="{{ route('user.bodyfat.index') }}" class="btn btn-primary me-2" style="padding: 10px 30px;background: #6fa8ff; color:#ffffff">
                <i data-feather="refresh-cw"></i> Tes Lagi
            </a>
            <a href="{{ route('user.history.index') }}" class="btn btn-outline-primary" style="padding: 10px 30px; background: #6fa8ff; color:#ffffff">
                <i data-feather="clock"></i> Lihat Riwayat
            </a>
        </div>

    </div>
</div>
<style>
    .btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    transition: all 0.3s ease;
    }
    .btn:hover {
    background: linear-gradient(135deg, #5568d3, #6a3f91);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    transform: translateY(-2px);
    }
</style>
@endsection

@section('scripts')
<script>
    feather.replace();
</script>
@endsection
