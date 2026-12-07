@extends('admin.layout.default')

@section('title', 'Detail Periode User')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="user"></i> Detail Periode: {{ $user->name }}</h4>
                    <a href="{{ route('admin.period.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- User Info Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: none; border-radius: 15px 15px 0 0;">
                <h5 class="mb-0" style="color: #1f2937;"><i data-feather="info"></i> Informasi User</h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <strong>Nama:</strong><br>
                        {{ $user->name }}
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Email:</strong><br>
                        {{ $user->email }}
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Gender:</strong><br>
                        <span class="badge" style="background: #ec4899; color: white;">{{ $user->gender == 'F' ? 'Perempuan' : 'Laki-laki' }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if($ongoing)
        <!-- Ongoing Period Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #f06292, #ec407a); border: none; border-radius: 15px 15px 0 0;">
                <h5 class="mb-0 text-white"><i data-feather="activity"></i> Periode Berlangsung</h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-4">
                        <strong>Tanggal Mulai:</strong><br>
                        {{ \Carbon\Carbon::parse($ongoing->start_date)->format('d M Y') }}
                    </div>
                    <div class="col-md-4">
                        <strong>Durasi Saat Ini:</strong><br>
                        {{ \Carbon\Carbon::parse($ongoing->start_date)->diffInDays(now()) + 1 }} hari
                    </div>
                    <div class="col-md-4">
                        <strong>Intensitas:</strong><br>
                        <span class="badge" style="background: {{ $ongoing->flow_intensity == 'berat' ? '#ef4444' : ($ongoing->flow_intensity == 'sedang' ? '#f59e0b' : '#3b82f6') }}; color: white;">
                            {{ ucfirst($ongoing->flow_intensity ?? '-') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($prediction)
        <!-- Prediction Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #fbbf24, #f59e0b); border: none; border-radius: 15px 15px 0 0;">
                <h5 class="mb-0 text-white"><i data-feather="calendar"></i> Prediksi Periode Berikutnya</h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <strong>Periode Berikutnya:</strong><br>
                        {{ \Carbon\Carbon::parse($prediction['next_period_date'])->format('d M Y') }}
                    </div>
                    <div class="col-md-3 mb-3">
                        <strong>Masa Subur:</strong><br>
                        {{ \Carbon\Carbon::parse($prediction['fertility_window_start'])->format('d M') }} - {{ \Carbon\Carbon::parse($prediction['fertility_window_end'])->format('d M Y') }}
                    </div>
                    <div class="col-md-3 mb-3">
                        <strong>Ovulasi:</strong><br>
                        {{ \Carbon\Carbon::parse($prediction['ovulation_date'])->format('d M Y') }}
                    </div>
                    <div class="col-md-3 mb-3">
                        <strong>Rata-rata Siklus:</strong><br>
                        {{ $prediction['avg_cycle_length'] ?? $prediction['average_cycle_length'] ?? 28 }} hari
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Health Tips Section -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981, #059669); border: none; border-radius: 15px 15px 0 0;">
                <h5 class="mb-0 text-white"><i data-feather="lightbulb"></i> Saran Kesehatan</h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    @php
                        $tips = App\Models\PeriodHealthTip::where('is_active', true)
                            ->orderBy('category')
                            ->orderBy('order')
                            ->limit(6)
                            ->get();
                    @endphp

                    @if($tips->count() > 0)
                        @foreach($tips as $tip)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100" style="border-left: 4px solid #10b981; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                <div class="card-body p-3">
                                    <span class="badge mb-2" style="background: #10b981; color: white; font-size: 10px;">
                                        {{ str_replace('_', ' ', ucwords($tip->category)) }}
                                    </span>
                                    <h6 class="card-title mb-2" style="font-size: 14px; font-weight: 600;">{{ $tip->title }}</h6>
                                    <p class="card-text mb-0" style="font-size: 13px; color: #6b7280;">{{ \Str::limit($tip->description, 100) }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center py-3">
                            <p class="text-muted mb-0">Belum ada tips kesehatan. Tambahkan di menu Health Tips.</p>
                        </div>
                    @endif
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('admin.period.tips.index') }}" class="btn btn-sm btn-outline-success" style="border-radius: 8px;">
                        <i data-feather="plus"></i> Kelola Tips Kesehatan
                    </a>
                </div>
            </div>
        </div>

        <!-- History Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: none; border-radius: 15px 15px 0 0;">
                <h5 class="mb-0" style="color: #1f2937;"><i data-feather="clock"></i> Riwayat Periode</h5>
            </div>
            <div class="card-body p-4">
                @if($periods->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Durasi</th>
                                    <th>Siklus</th>
                                    <th>Intensitas</th>
                                    <th>Gejala</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($periods as $index => $period)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}</td>
                                    <td>
                                        @if($period->end_date)
                                            {{ \Carbon\Carbon::parse($period->end_date)->format('d M Y') }}
                                        @else
                                            <span class="badge" style="background: #fbbf24; color: white;">Berlangsung</span>
                                        @endif
                                    </td>
                                    <td>{{ $period->period_length ? round($period->period_length) . ' hari' : '-' }}</td>
                                    <td>{{ $period->cycle_length ? $period->cycle_length . ' hari' : '-' }}</td>
                                    <td>
                                        @if($period->flow_intensity)
                                            <span class="badge" style="background: {{ $period->flow_intensity == 'berat' ? '#ef4444' : ($period->flow_intensity == 'sedang' ? '#f59e0b' : '#3b82f6') }}; color: white;">
                                                {{ ucfirst($period->flow_intensity) }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($period->symptoms && count($period->symptoms) > 0)
                                            <div style="max-width: 300px;">
                                                @foreach($period->symptoms as $symptom)
                                                    <span class="badge" style="background: #94a3b8; color: white; margin: 2px;">{{ str_replace('_', ' ', ucfirst($symptom)) }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i data-feather="inbox" style="width: 64px; height: 64px; color: #cbd5e1; margin-bottom: 16px;"></i>
                        <p class="text-muted">Belum ada riwayat periode.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
