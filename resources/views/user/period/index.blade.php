@extends('user.layout.default')

@section('title', 'Period Tracker - Dashboard')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #ec4899; border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h4 class="mb-0 text-white"><i data-feather="calendar"></i> Period Tracker - Dashboard</h4>
                    <div class="btn-group mt-2 mt-md-0" role="group">
                        <a href="{{ route('user.period.create') }}" class="btn btn-light btn-sm">
                            <i data-feather="plus"></i> Tambah
                        </a>
                        <a href="{{ route('user.period.calendar') }}" class="btn btn-light btn-sm">
                            <i data-feather="calendar"></i> Kalender
                        </a>
                        <a href="{{ route('user.period.history') }}" class="btn btn-light btn-sm">
                            <i data-feather="list"></i> Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Status Saat Ini -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: #ec4899; border: none; padding: 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="activity"></i> Status Saat Ini</h5>
                    </div>
                    <div class="card-body p-4">
                        @if($ongoingPeriod)
                            <div class="alert alert-info" style="background: #ffe5f2;border-radius: 10px; border-left: 4px solid #ec4899;">
                                <h6 class="mb-2"><i data-feather="info"></i> Periode Sedang Berlangsung</h6>
                                <p class="mb-1"><strong>Mulai:</strong> {{ \Carbon\Carbon::parse($ongoingPeriod->start_date)->format('d M Y') }}</p>
                                @php
                                    $start = \Carbon\Carbon::parse($ongoingPeriod->start_date)->startOfDay();
                                    $today = now()->startOfDay();
                                    $dayNumber = (int) $start->diffInDays($today) + 1;
                                    if ($dayNumber < 1) $dayNumber = 1;
                                @endphp
                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-3" style="gap: 10px;">
                                    <div>
                                        <div class="text-muted" style="font-size: 12px;">Hari Ke</div>
                                        <div style="font-size: 26px; font-weight: 800; color: #1d4ed8; line-height: 1;">
                                            {{ $dayNumber }}
                                        </div>
                                    </div>
                                    <span class="badge" style="background: #dbeafe; color: #1d4ed8; font-weight: 700; padding: 8px 10px; border-radius: 999px;">
                                        Periode aktif
                                    </span>
                                </div>

                                <form id="end-period-form" action="{{ route('user.period.update', $ongoingPeriod->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="end_date" value="{{ now()->format('Y-m-d') }}">
                                    <button type="button" class="btn btn-warning btn-sm" style="background:#f0fffa; color:#059669;: 8px;" onclick="confirmEndPeriod()">
                                        <i data-feather="check"></i> Akhiri Periode Hari Ini
                                    </button>
                                    <a href="{{ route('user.period.create') }}" class="btn btn-light btn-sm ms-2" style="border-radius: 8px;">
                                        <i data-feather="edit"></i> Ubah Detail
                                    </a>
                                </form>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i data-feather="check-circle" style="width: 48px; height: 48px; color: #10b981;"></i>
                                <p class="text-muted mt-3 mb-0">Tidak ada periode yang sedang berlangsung.</p>

                                <form action="{{ route('user.period.store') }}" method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="start_date" value="{{ now()->format('Y-m-d') }}">
                                    <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 8px;">
                                        <i data-feather="droplet"></i> Saya sedang haid hari ini
                                    </button>
                                    <div class="mt-2">
                                        <a href="{{ route('user.period.create') }}" class="small text-muted" style="text-decoration: none;">
                                            Isi detail (gejala/intensitas/catatan)
                                        </a>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Prediksi Periode Berikutnya -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background:#ec4899; border: none; padding: 20px;">
                        <h5 class="mb-0 text-white"><i data-feather="calendar-check"></i> Prediksi Periode Berikutnya</h5>
                    </div>
                    <div class="card-body p-4">
                        @if($prediction)
                            <div class="mb-3 text-center">
                                <p class="mb-2"><strong>Perkiraan Mulai:</strong></p>
                                <h4 class="text-primary mb-0">{{ \Carbon\Carbon::parse($prediction['next_period_date'])->format('d M Y') }}</h4>
                                @php
                                    $daysUntil = round(now()->diffInDays($prediction['next_period_date'], false));
                                @endphp
                                <small class="text-muted">{{ abs($daysUntil) }} hari {{ $daysUntil >= 0 ? 'lagi' : 'yang lalu' }}</small>
                            </div>

                            <hr>

                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div style="background: #f0fdf4; padding: 15px; border-radius: 10px;">
                                        <i data-feather="sun" style="width: 24px; height: 24px; color: #10b981;"></i>
                                        <p class="mb-1 mt-2 small text-muted">Masa Subur</p>
                                        <strong style="font-size: 13px;">{{ \Carbon\Carbon::parse($prediction['fertility_window_start'])->format('d') }} - {{ \Carbon\Carbon::parse($prediction['fertility_window_end'])->format('d M') }}</strong>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div style="background: #fef3c7; padding: 15px; border-radius: 10px;">
                                        <i data-feather="target" style="width: 24px; height: 24px; color: #f59e0b;"></i>
                                        <p class="mb-1 mt-2 small text-muted">Ovulasi</p>
                                        <strong style="font-size: 13px;">{{ \Carbon\Carbon::parse($prediction['ovulation_date'])->format('d M Y') }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center" style="background: #f8f9fa; padding: 10px; border-radius: 8px;">
                                <small class="text-muted">Rata-rata Siklus: <strong>{{ $prediction['average_cycle_length'] ?? 28 }} hari</strong></small>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i data-feather="alert-circle" style="width: 48px; height: 48px; color: #94a3b8;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada data cukup untuk prediksi. Tambahkan minimal 3 periode untuk prediksi akurat.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat 3 Periode Terakhir -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #ec4899; border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white"><i data-feather="clock"></i> 3 Periode Terakhir</h5>
                    <a href="{{ route('user.period.history') }}" class="btn btn-light btn-sm">
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                @if($recentPeriods->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="border-radius: 8px 0 0 8px;">Mulai</th>
                                    <th>Selesai</th>
                                    <th>Durasi</th>
                                    <th>Siklus</th>
                                    <th style="border-radius: 0 8px 8px 0;">Intensitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPeriods as $period)
                                <tr>
                                    <td><strong>{{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}</strong></td>
                                    <td>{{ $period->end_date ? \Carbon\Carbon::parse($period->end_date)->format('d M Y') : '-' }}</td>
                                    <td>
                                        @if($period->period_length)
                                            <span class="badge" style="background: #e0e7ff; color: #4f46e5;">{{ $period->period_length }} hari</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($period->cycle_length)
                                            <span class="badge" style="background: #dbeafe; color: #1d4ed8;">{{ $period->cycle_length }} hari</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($period->flow_intensity)
                                            <span class="badge" style="background: {{ $period->flow_intensity == 'berat' ? '#ef4444' : ($period->flow_intensity == 'sedang' ? '#f59e0b' : '#3b82f6') }}; color: white;">
                                                {{ ucfirst($period->flow_intensity) }}
                                            </span>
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
                        <p class="text-muted mb-3">Belum ada riwayat periode.</p>
                        <a href="{{ route('user.period.create') }}" class="btn btn-primary" style="border-radius: 10px;">
                            <i data-feather="plus"></i> Tambah Periode Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tips Kesehatan -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981, #059669); border: none; padding: 20px;">
                <h5 class="mb-0 text-white"><i data-feather="heart"></i> Tips Kesehatan untuk Anda</h5>
            </div>
            <div class="card-body p-4">
                @if($tips && $tips->count() > 0)
                    <div class="row">
                        @foreach($tips as $tip)
                        <div class="col-md-6 mb-3">
                            <div style="border-left: 4px solid #10b981; padding: 15px; background: #f0fdf4; border-radius: 8px; height: 100%;">
                                <h6 style="color: #059669; font-weight: 600; margin-bottom: 8px;">
                                    <i data-feather="check-circle" style="width: 16px; height: 16px;"></i>
                                    {{ $tip->title }}
                                </h6>
                                <p style="font-size: 14px; color: #166534; margin: 0; line-height: 1.6;">{{ $tip->description }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Tidak ada tips saat ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    function confirmEndPeriod() {
        Swal.fire({
            title: 'Akhiri Periode Hari Ini?',
            text: 'Apakah Anda yakin ingin mengakhiri periode hari ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Akhiri!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('end-period-form').submit();
            }
        });
    }
</script>
@endsection
