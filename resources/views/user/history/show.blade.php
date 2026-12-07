@extends('user.layout.default')

@section('title', 'Detail History - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="file-text"></i> Detail History</h4>
                    <a href="{{ route('user.history.index') }}" class="btn btn-light btn-sm">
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
                                    <span class="badge" style="background: {{ $history->feature_type == 'zodiac' ? '#667eea' : '#10b981' }}; color: white; font-size: 14px;">
                                        {{ ucfirst($history->feature_type) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Token Digunakan</label>
                                <p class="mb-0">
                                    <span class="badge" style="background: #fbbf24; color: #000; font-size: 14px;">
                                        <i data-feather="zap" style="width: 14px; height: 14px;"></i> {{ $history->tokens_used }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Tanggal & Waktu</label>
                                <p class="mb-0"><strong>{{ $history->created_at->format('d F Y, H:i') }}</strong></p>
                                <small class="text-muted">{{ $history->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Input Data - Hide for MBTI since it has no input -->
                @if($history->feature_type !== 'mbti')
                <div class="card mb-4" style="border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.05); border-radius: 10px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="edit"></i> Data Input</h5>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        @if($history->input_data && is_array($history->input_data))
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        @foreach($history->input_data as $key => $value)
                                        <tr>
                                            <td width="30%" style="background: #f8f9fa;"><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                            <td>{{ is_array($value) ? json_encode($value) : $value }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">Tidak ada data input</p>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Result Data -->
                <div class="card" style="border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.05); border-radius: 10px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; padding: 15px 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="check-circle"></i> Hasil</h5>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        @if($history->result_data)
                            @if($history->feature_type == 'zodiac')
                                <!-- Zodiac Result Display -->
                                <div class="text-center mb-4">
                                    <div style="font-size: 64px; margin-bottom: 15px;">{{ $history->result_data['symbol'] ?? '-' }}</div>
                                    <h3>{{ $history->result_data['name'] ?? 'Unknown' }}</h3>
                                    <p class="text-muted">{{ $history->result_data['element'] ?? '' }}</p>
                                    @if(isset($history->result_data['date_range']))
                                        <span class="badge bg-secondary">{{ $history->result_data['date_range'] }}</span>
                                    @endif
                                </div>

                                <!-- Detailed Zodiac Information -->
                                <div class="row mt-4">
                                    @if(isset($history->result_data['lucky_number']))
                                    <div class="col-md-6 mb-3">
                                        <div class="card" style="background: #f0f9ff; border: 1px solid #bae6fd;">
                                            <div class="card-body">
                                                <h6 class="text-primary"><i data-feather="award"></i> Lucky Number</h6>
                                                <p class="mb-0"><strong>{{ $history->result_data['lucky_number'] }}</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if(isset($history->result_data['lucky_color']))
                                    <div class="col-md-6 mb-3">
                                        <div class="card" style="background: #fef3c7; border: 1px solid #fbbf24;">
                                            <div class="card-body">
                                                <h6 class="text-warning"><i data-feather="droplet"></i> Lucky Color</h6>
                                                <p class="mb-0"><strong>{{ $history->result_data['lucky_color'] }}</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if(isset($history->result_data['description']))
                                    <div class="col-12 mb-3">
                                        <div class="card" style="background: #f3f4f6; border: 1px solid #d1d5db;">
                                            <div class="card-body">
                                                <h6><i data-feather="info"></i> Deskripsi</h6>
                                                <p class="mb-0">{{ $history->result_data['description'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if(isset($history->result_data['characteristics']))
                                    <div class="col-12 mb-3">
                                        <div class="card" style="background: #ede9fe; border: 1px solid #a78bfa;">
                                            <div class="card-body">
                                                <h6 class="text-purple"><i data-feather="star"></i> Karakteristik</h6>
                                                <p class="mb-0">{{ $history->result_data['characteristics'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if(isset($history->result_data['strengths']))
                                    <div class="col-md-6 mb-3">
                                        <div class="card" style="background: #d1fae5; border: 1px solid #34d399;">
                                            <div class="card-body">
                                                <h6 class="text-success"><i data-feather="thumbs-up"></i> Kelebihan</h6>
                                                <p class="mb-0">{{ $history->result_data['strengths'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if(isset($history->result_data['weaknesses']))
                                    <div class="col-md-6 mb-3">
                                        <div class="card" style="background: #fee2e2; border: 1px solid #fca5a5;">
                                            <div class="card-body">
                                                <h6 class="text-danger"><i data-feather="thumbs-down"></i> Kelemahan</h6>
                                                <p class="mb-0">{{ $history->result_data['weaknesses'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            @elseif($history->feature_type == 'mbti')
                                <!-- MBTI Result Display - Enhanced Version -->
                                @php
                                    $description = is_array($history->result_data) ? ($history->result_data['description'] ?? '') : '';
                                    $strengths = is_array($history->result_data) ? ($history->result_data['strengths'] ?? '') : '';
                                    $weaknesses = is_array($history->result_data) ? ($history->result_data['weaknesses'] ?? '') : '';
                                    $careers = is_array($history->result_data) ? ($history->result_data['recommended_careers'] ?? '') : '';
                                    $typeCode = is_array($history->result_data) ? ($history->result_data['type'] ?? 'Unknown') : 'Unknown';
                                    $typeImg = is_array($history->result_data) ? ($history->result_data['img'] ?? null) : null;
                                    $dbLetterMeanings = is_array($history->result_data) ? ($history->result_data['letter_meanings'] ?? null) : null;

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

                                <!-- MBTI Type Card with Gradient -->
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
                                                {{ is_array($history->result_data) ? ($history->result_data['title'] ?? 'Unknown') : 'Unknown' }}
                                            </h3>
                                            <p class="mbti-hero-tagline mb-0" style="color: rgba(255, 255, 255, 0.95); font-size: 1.2rem; font-style: italic; margin-top: 15px;">
                                                "{{ is_array($history->result_data) ? ($history->result_data['tagline'] ?? '') : '' }}"
                                            </p>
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
                            @else
                                <!-- Generic Result Display -->
                                @if(is_array($history->result_data))
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                @foreach($history->result_data as $key => $value)
                                                <tr>
                                                    <td width="30%" style="background: #f8f9fa;"><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                                    <td>{{ is_array($value) ? json_encode($value) : $value }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-muted">Format data tidak valid</p>
                                @endif
                            @endif
                        @else
                            <p class="text-muted">Tidak ada data hasil</p>
                        @endif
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

@media (max-width: 768px) {
    .main-wrapper {
        padding: 18px 0 18px 0 !important;
    }
}
</style>
@endsection
