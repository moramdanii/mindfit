@extends('user.layout.default')

@section('title', 'Hasil Test MBTI - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h4 class="mb-0 text-white"><i data-feather="check-circle"></i> Hasil Test MBTI</h4>
                    <div class="mt-2 mt-md-0">
                        <a href="{{ route('user.history.index') }}" class="btn btn-light btn-sm me-2">
                            <i data-feather="list"></i> Lihat History
                        </a>
                        <a href="{{ route('user.mbti.index') }}" class="btn btn-light btn-sm">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Tipe MBTI -->
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header text-center" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 30px 20px;">
                        <h6 class="text-white mb-2">Tipe Kepribadian Anda</h6>
                        <h1 class="text-white mb-0" style="font-weight: bold; font-size: 4rem;">{{ $result->mbtiType->type }}</h1>
                    </div>
                    <div class="card-body text-center" style="padding: 25px;">
                        <h5 class="mb-3" style="color: #667eea; font-weight: 600;">{{ $result->mbtiType->name }}</h5>
                        <p class="text-muted">{{ $result->mbtiType->tagline }}</p>

                        <div class="mt-4">
                            <small class="text-muted">Tanggal Test:</small><br>
                            <strong>{{ $result->created_at->format('d M Y H:i') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="col-md-8 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="book-open"></i> Deskripsi Kepribadian</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <p style="line-height: 1.8; text-align: justify;">
                            {{ $result->mbtiType->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Kelebihan -->
            <div class="col-md-6 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #43e97b, #38f9d7); border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="star"></i> Kelebihan</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <ul class="list-unstyled mb-0">
                            @if($result->mbtiType && $result->mbtiType->strengths)
                                @foreach(explode("\n", $result->mbtiType->strengths) as $strength)
                                    @if(trim($strength))
                                        <li class="mb-2">
                                            <i data-feather="check-circle" style="width: 18px; height: 18px; color: #43e97b;"></i>
                                            {{ trim($strength) }}
                                        </li>
                                    @endif
                                @endforeach
                            @else
                                <li class="text-muted">Tidak ada data kelebihan</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Kelemahan -->
            <div class="col-md-6 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #fa709a, #fee140); border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="alert-circle"></i> Kelemahan</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <ul class="list-unstyled mb-0">
                            @if($result->mbtiType && $result->mbtiType->weaknesses)
                                @foreach(explode("\n", $result->mbtiType->weaknesses) as $weakness)
                                    @if(trim($weakness))
                                        <li class="mb-2">
                                            <i data-feather="alert-triangle" style="width: 18px; height: 18px; color: #fa709a;"></i>
                                            {{ trim($weakness) }}
                                        </li>
                                    @endif
                                @endforeach
                            @else
                                <li class="text-muted">Tidak ada data kelemahan</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekomendasi Karir -->
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="briefcase"></i> Rekomendasi Karir</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <div class="row">
                            @if($result->mbtiType && $result->mbtiType->recommended_careers)
                                @foreach(explode(',', $result->mbtiType->recommended_careers) as $career)
                                    @if(trim($career))
                                        <div class="col-md-3 col-sm-6 mb-3">
                                            <div class="badge" style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 10px 15px; font-size: 14px; font-weight: 500; width: 100%;">
                                                {{ trim($career) }}
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="col-12">
                                    <p class="text-muted mb-0">Tidak ada data rekomendasi karir</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row">
            <div class="col-12 mb-4">
                <div class="text-center">
                    <a href="{{ route('user.history.index') }}" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 12px 40px; border-radius: 10px; font-weight: 600;">
                        <i data-feather="list"></i> Lihat Semua History
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();
</script>
@endsection

@section('styles')
<style>
/* Mobile Responsive untuk Result Page */
@media (max-width: 768px) {
    .card-header h4 {
        font-size: 1.1rem !important;
    }

    .card-header h1 {
        font-size: 3rem !important;
    }

    .card-body {
        padding: 20px !important;
    }

    .btn-light.btn-sm {
        font-size: 0.8rem;
        padding: 6px 12px;
    }
}

@media (max-width: 576px) {
    .card-header h4 {
        font-size: 1rem !important;
    }

    .card-header h1 {
        font-size: 2.5rem !important;
    }

    .card-body h5 {
        font-size: 1rem !important;
    }

    .card-body {
        padding: 15px !important;
    }

    .badge {
        font-size: 0.85rem !important;
        padding: 8px 12px !important;
    }

    .btn-lg {
        padding: 10px 25px !important;
        font-size: 0.95rem !important;
    }
}
</style>
@endsection
