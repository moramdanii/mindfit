@extends('admin.layout.default')

@section('title', 'Detail Hasil MBTI - Admin MindFit')

@section('content')
@php
    $description = $mbtiType->description ?? '';
    $strengths = $mbtiType->strengths ?? '';
    $weaknesses = $mbtiType->weaknesses ?? '';
    $careers = $mbtiType->recommended_careers ?? '';
    $typeCode = $mbtiType->type ?? ($result->type ?? 'Unknown');
    $typeImg = $mbtiType->img ?? null;
    $dbLetterMeanings = $mbtiType->letter_meanings ?? null;

    $letterMap = [
        'E' => 'Extraversion (Ekstrovert) — energi dari interaksi & aktivitas luar',
        'I' => 'Introversion (Introvert) — energi dari refleksi & dunia internal',
        'S' => 'Sensing (Pengindraan) — fokus pada fakta, detail, dan hal nyata',
        'N' => 'Intuition (Intuisi) — fokus pada pola, ide, dan kemungkinan',
        'T' => 'Thinking (Berpikir) — mengambil keputusan dengan logika/objektivitas',
        'F' => 'Feeling (Perasaan) — mengambil keputusan dengan nilai & empati',
        'J' => 'Judging (Terstruktur) — suka rencana, teratur, dan kepastian',
        'P' => 'Perceiving (Fleksibel) — adaptif, spontan, dan terbuka pilihan',
    ];
@endphp

<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="file-text"></i> Detail Hasil MBTI</h4>
                    <a href="{{ route('admin.mbti.results') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="card-body" style="padding: 30px;">
                <!-- Info Card -->
                <div class="card mb-4" style="background: #f8f9fa; border: none; border-radius: 10px;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Fitur</label>
                                <p class="mb-0">
                                    <span class="badge" style="background: #10b981; color: white; font-size: 14px;">
                                        Mbti
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Token Digunakan</label>
                                <p class="mb-0">
                                    <span class="badge" style="background: #fbbf24; color: #000; font-size: 14px;">
                                        <i data-feather="zap" style="width: 14px; height: 14px;"></i> {{ $result->token_used }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Tanggal & Waktu</label>
                                <p class="mb-0"><strong>{{ $result->created_at->format('d F Y, H:i') }}</strong></p>
                                <small class="text-muted">{{ $result->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="col-12">
                                <hr style="border-color: #e5e7eb;" class="my-2">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <span class="text-muted" style="font-size: 13px;"><i data-feather="user" style="width: 14px; height: 14px;"></i> {{ $result->user->name }}</span>
                                    <span class="text-muted" style="font-size: 13px;"><i data-feather="mail" style="width: 14px; height: 14px;"></i> {{ $result->user->email }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MBTI Type Card with Gradient (same as user) -->
                <div class="card mb-4" style="border: none; box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15); border-radius: 15px; overflow: hidden;">
                    <div class="mbti-hero-bg" style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 40px; text-align: center;">
                        <div class="mbti-hero-card" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; margin: 0 auto; max-width: 500px;">
                            @if(!empty($typeImg))
                                <div class="mb-3">
                                    <img class="mbti-hero-img" src="{{ asset($typeImg) }}" alt="{{ $typeCode }}" style="max-width: 170px; width: 100%; height: auto; filter: drop-shadow(0 10px 25px rgba(0,0,0,0.25));">
                                </div>
                            @endif
                            <h1 class="mbti-hero-type mb-3" style="color: white; font-size: 4rem; font-weight: 900; letter-spacing: 3px; text-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                {{ $typeCode }}
                            </h1>
                            <h3 class="mbti-hero-title mb-2" style="color: white; font-size: 1.8rem; font-weight: 600;">
                                {{ $mbtiType->name ?? 'Unknown' }}
                            </h3>
                            @if(!empty($mbtiType->tagline))
                                <p class="mbti-hero-tagline mb-0" style="color: rgba(255, 255, 255, 0.95); font-size: 1.2rem; font-style: italic; margin-top: 15px;">
                                    "{{ $mbtiType->tagline }}"
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Letter Meaning -->
                @if(!empty($typeCode) && $typeCode !== 'Unknown')
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px; border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0 text-white"><i data-feather="info" style="width: 20px; height: 20px;"></i> Arti Huruf MBTI</h5>
                    </div>
                    <div class="card-body" style="padding: 22px;">
                        <div class="row">
                            @foreach(str_split($typeCode) as $letter)
                                <div class="col-md-3 col-12 mb-3">
                                    <div class="card h-100" style="border: 1px solid #e5e7eb; border-radius: 12px;">
                                        <div class="card-body" style="padding: 14px;">
                                            <div style="font-size: 22px; font-weight: 900; color: #667eea; letter-spacing: 1px;">{{ $letter }}</div>
                                            @php
                                                $meaning = is_array($dbLetterMeanings) ? ($dbLetterMeanings[$letter] ?? null) : null;
                                                $meaningLabel = is_array($meaning) ? ($meaning['label'] ?? null) : null;
                                                $meaningDesc = is_array($meaning) ? ($meaning['description'] ?? null) : null;
                                            @endphp
                                            <div style="margin-top: 6px; font-size: 13px; color: #374151; line-height: 1.5;">
                                                @if(!empty($meaningLabel) || !empty($meaningDesc))
                                                    @if(!empty($meaningLabel))
                                                        <div style="font-weight: 700;">{{ $meaningLabel }}</div>
                                                    @endif
                                                    @if(!empty($meaningDesc))
                                                        <div style="margin-top: 4px; color: #4b5563;">{{ $meaningDesc }}</div>
                                                    @endif
                                                @else
                                                    {{ $letterMap[$letter] ?? '-' }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Description Card -->
                @if(!empty($description))
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; padding: 20px; border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0 text-white"><i data-feather="book-open" style="width: 20px; height: 20px;"></i> Deskripsi Kepribadian</h5>
                    </div>
                    <div class="card-body" style="padding: 30px;">
                        <p class="mb-0" style="line-height: 2; font-size: 1.05rem; color: #374151; text-align: justify;">{{ $description }}</p>
                    </div>
                </div>
                @endif

                <!-- Strengths & Weaknesses Row -->
                <div class="row mb-4">
                    @if(!empty($strengths))
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(67, 233, 123, 0.15); border-radius: 15px; overflow: hidden;">
                            <div class="card-header" style="background: linear-gradient(135deg, #43e97b, #38f9d7); border: none; padding: 20px;">
                                <h5 class="mb-0 text-white"><i data-feather="star" style="width: 20px; height: 20px;"></i> Kelebihan</h5>
                            </div>
                            <div class="card-body" style="padding: 25px; background: linear-gradient(to bottom, rgba(67, 233, 123, 0.05), white);">
                                <ul class="mb-0" style="padding-left: 25px; line-height: 2;">
                                    @foreach(explode("\n", $strengths) as $strength)
                                        @if(trim($strength))
                                            <li style="margin-bottom: 12px; font-size: 1rem; color: #1f2937;">
                                                <i data-feather="check-circle" style="width: 16px; height: 16px; color: #43e97b; margin-right: 5px;"></i>
                                                {{ trim($strength) }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($weaknesses))
                    <div class="col-md-6">
                        <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(250, 112, 154, 0.15); border-radius: 15px; overflow: hidden;">
                            <div class="card-header" style="background: linear-gradient(135deg, #fa709a, #fee140); border: none; padding: 20px;">
                                <h5 class="mb-0 text-white"><i data-feather="alert-circle" style="width: 20px; height: 20px;"></i> Kelemahan</h5>
                            </div>
                            <div class="card-body" style="padding: 25px; background: linear-gradient(to bottom, rgba(250, 112, 154, 0.05), white);">
                                <ul class="mb-0" style="padding-left: 25px; line-height: 2;">
                                    @foreach(explode("\n", $weaknesses) as $weakness)
                                        @if(trim($weakness))
                                            <li style="margin-bottom: 12px; font-size: 1rem; color: #1f2937;">
                                                <i data-feather="alert-triangle" style="width: 16px; height: 16px; color: #fa709a; margin-right: 5px;"></i>
                                                {{ trim($weakness) }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Recommended Careers -->
                @if(!empty($careers))
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(102, 126, 234, 0.12); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="briefcase" style="width: 20px; height: 20px;"></i> Rekomendasi Karir</h5>
                    </div>
                    <div class="card-body" style="padding: 30px; background: linear-gradient(to bottom, rgba(102, 126, 234, 0.05), white);">
                        <div class="row g-3">
                            @foreach(explode(',', $careers) as $career)
                                @if(trim($career))
                                    <div class="col-md-3 col-sm-6">
                                        <div class="badge w-100" style="background: linear-gradient(135deg, #667eea, #764ba2); font-size: 0.95rem; padding: 12px 15px; font-weight: 500; box-shadow: 0 3px 10px rgba(102, 126, 234, 0.2);">
                                            {{ trim($career) }}
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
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
@media (max-width: 576px) {
    .mbti-hero-bg {
        padding: 22px !important;
    }

    .mbti-hero-card {
        padding: 18px !important;
    }

    .mbti-hero-img {
        max-width: 130px !important;
    }

    .mbti-hero-type {
        font-size: 2.6rem !important;
        letter-spacing: 2px !important;
        margin-bottom: 10px !important;
    }

    .mbti-hero-title {
        font-size: 1.25rem !important;
    }

    .mbti-hero-tagline {
        font-size: 0.95rem !important;
        margin-top: 10px !important;
    }
}
</style>
@endsection
