@extends('user.layout.default')

@section('title', 'Riwayat Periode')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #ec4899; border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h4 class="mb-0 text-white"><i data-feather="list"></i> Riwayat Periode</h4>
                    <a href="{{ route('user.period.create') }}" class="btn btn-light btn-sm mt-2 mt-md-0">
                        <i data-feather="plus"></i> Tambah Baru
                    </a>
                </div>
            </div>
        </div>

        @if($periods->count() > 0)
            <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table id="periodsTable" class="table table-hover" style="width:100%">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Durasi</th>
                                    <th>Siklus</th>
                                    <th>Intensitas</th>
                                    <th>Gejala</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($periods as $period)
                                <tr>
                                    <td>
                                        <strong>{{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}</strong>
                                        @if(!$period->end_date)
                                            <br><span class="badge bg-warning text-dark">Berlangsung</span>
                                        @endif
                                    </td>
                                    <td>{{ $period->end_date ? \Carbon\Carbon::parse($period->end_date)->format('d M Y') : '-' }}</td>
                                    <td>
                                        @if($period->period_length)
                                            <span class="badge" style="background: #e0e7ff; color: #4f46e5;">{{ round($period->period_length) }} hari</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($period->cycle_length)
                                            <span class="badge" style="background: #dbeafe; color: #1d4ed8;">{{ round($period->cycle_length) }} hari</span>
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
                                    <td>
                                        @if($period->symptoms && count($period->symptoms) > 0)
                                            @php
                                                $symptomTranslations = [
                                                    'headache' => 'Sakit Kepala',
                                                    'cramps' => 'Kram Perut',
                                                    'mood_swings' => 'Mood Swing',
                                                    'fatigue' => 'Kelelahan',
                                                    'bloating' => 'Kembung',
                                                    'back_pain' => 'Sakit Punggung',
                                                    'breast_tenderness' => 'Nyeri Payudara',
                                                    'nausea' => 'Mual',
                                                    'anxiety' => 'Cemas',
                                                    'irritability' => 'Mudah Tersinggung',
                                                    'pelvic_pain' => 'Nyeri Panggul'
                                                ];
                                                $displaySymptoms = array_map(function($s) use ($symptomTranslations) {
                                                    return $symptomTranslations[$s] ?? ucfirst(str_replace('_', ' ', $s));
                                                }, array_slice($period->symptoms, 0, 2));
                                            @endphp
                                            <small>{{ implode(', ', $displaySymptoms) }}{{ count($period->symptoms) > 2 ? '...' : '' }}</small>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $period->id }}" style="border-radius: 6px;">
                                            <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deletePeriod({{ $period->id }})" style="border-radius: 6px;">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                        <form id="delete-form-{{ $period->id }}" action="{{ route('user.period.destroy', $period->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Durasi</th>
                                    <th>Siklus</th>
                                    <th>Intensitas</th>
                                    <th>Gejala</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="card text-center py-5" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                <div class="card-body">
                    <i data-feather="inbox" style="width: 64px; height: 64px; color: #cbd5e1; margin-bottom: 16px;"></i>
                    <p class="text-muted">Belum ada riwayat periode. Mulai catat periode pertama Anda!</p>
                    <a href="{{ route('user.period.create') }}" class="btn btn-primary mt-3" style="border-radius: 10px;">
                        <i data-feather="plus"></i> Tambah Periode Pertama
                    </a>
                </div>
            </div>
        @endif

        <!-- Modals for Each Period -->
        @foreach($periods as $period)
        <div class="modal fade" id="detailModal{{ $period->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 15px;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 15px 15px 0 0;">
                        <h5 class="modal-title text-white"><i data-feather="calendar"></i> Detail Periode - {{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div style="background: #f3f4f6; padding: 15px; border-radius: 10px;">
                                    <small class="text-muted d-block mb-1">Tanggal Mulai</small>
                                    <strong>{{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}</strong>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div style="background: #f3f4f6; padding: 15px; border-radius: 10px;">
                                    <small class="text-muted d-block mb-1">Tanggal Selesai</small>
                                    <strong>{{ $period->end_date ? \Carbon\Carbon::parse($period->end_date)->format('d M Y') : 'Belum selesai' }}</strong>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div style="background: #f3f4f6; padding: 15px; border-radius: 10px;">
                                    <small class="text-muted d-block mb-1">Durasi Periode</small>
                                    <strong>{{ $period->period_length ? round($period->period_length) . ' hari' : '-' }}</strong>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div style="background: #f3f4f6; padding: 15px; border-radius: 10px;">
                                    <small class="text-muted d-block mb-1">Panjang Siklus</small>
                                    <strong>{{ $period->cycle_length ? round($period->cycle_length) . ' hari' : '-' }}</strong>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div style="background: #f3f4f6; padding: 15px; border-radius: 10px;">
                                    <small class="text-muted d-block mb-1">Intensitas</small>
                                    @if($period->flow_intensity)
                                        <span class="badge" style="background: {{ $period->flow_intensity == 'berat' ? '#ef4444' : ($period->flow_intensity == 'sedang' ? '#f59e0b' : '#3b82f6') }}; color: white;">
                                            {{ ucfirst($period->flow_intensity) }}
                                        </span>
                                    @else
                                        <strong>-</strong>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div style="background: #f3f4f6; padding: 15px; border-radius: 10px;">
                                    <small class="text-muted d-block mb-1">Gejala</small>
                                    @if($period->symptoms && count($period->symptoms) > 0)
                                        <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                            @foreach($period->symptoms as $symptom)
                                                @php
                                                    $symptomTranslations = [
                                                        'headache' => 'Sakit Kepala',
                                                        'cramps' => 'Kram Perut',
                                                        'mood_swings' => 'Mood Swing',
                                                        'fatigue' => 'Kelelahan',
                                                        'bloating' => 'Kembung',
                                                        'back_pain' => 'Sakit Punggung',
                                                        'breast_tenderness' => 'Nyeri Payudara',
                                                        'nausea' => 'Mual',
                                                        'anxiety' => 'Cemas',
                                                        'irritability' => 'Mudah Tersinggung',
                                                        'pelvic_pain' => 'Nyeri Panggul'
                                                    ];
                                                    $displaySymptom = $symptomTranslations[$symptom] ?? ucfirst(str_replace('_', ' ', $symptom));
                                                @endphp
                                                <span class="badge" style="background: #94a3b8; color: white; font-size: 11px;">{{ $displaySymptom }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <strong>-</strong>
                                    @endif
                                </div>
                            </div>

                            @if($period->notes)
                            <div class="col-12">
                                <div style="background: #f3f4f6; padding: 15px; border-radius: 10px;">
                                    <small class="text-muted d-block mb-1">Catatan</small>
                                    <p class="mb-0">{{ $period->notes }}</p>
                                </div>
                            </div>
                            @endif

                            @php
                                $relevantTips = collect();
                                $usedTipIds = [];

                                if($period->symptoms && count($period->symptoms) > 0) {
                                    // Map symptoms to specific categories - one category per symptom for better matching
                                    $symptomToCategory = [
                                        'headache' => 'nyeri_haid',
                                        'cramps' => 'nyeri_haid',
                                        'back_pain' => 'nyeri_haid',
                                        'pelvic_pain' => 'nyeri_haid',
                                        'breast_tenderness' => 'sebelum_periode',
                                        'bloating' => 'saat_periode',
                                        'nausea' => 'saat_periode',
                                        'fatigue' => 'makanan',
                                        'mood_swings' => 'sebelum_periode',
                                        'anxiety' => 'sebelum_periode',
                                        'irritability' => 'sebelum_periode'
                                    ];

                                    // Get unique categories from symptoms
                                    $symptomCategories = [];
                                    foreach($period->symptoms as $symptom) {
                                        if(isset($symptomToCategory[$symptom])) {
                                            $symptomCategories[] = $symptomToCategory[$symptom];
                                        }
                                    }
                                    $symptomCategories = array_unique($symptomCategories);

                                    // Get tips matching the symptoms, avoid duplicates
                                    if(count($symptomCategories) > 0) {
                                        $relevantTips = App\Models\PeriodHealthTip::where('is_active', true)
                                            ->whereIn('category', $symptomCategories)
                                            ->orderBy('order')
                                            ->get()
                                            ->unique('title')
                                            ->take(3);
                                        $usedTipIds = $relevantTips->pluck('id')->toArray();
                                    }
                                }

                                // If no tips found, show general tips
                                if($relevantTips->count() == 0) {
                                    $relevantTips = App\Models\PeriodHealthTip::where('is_active', true)
                                        ->where('category', 'umum')
                                        ->whereNotIn('id', $usedTipIds)
                                        ->orderBy('order')
                                        ->get()
                                        ->unique('title')
                                        ->take(3);
                                }
                            @endphp

                            @if($relevantTips->count() > 0)
                            <div class="col-12 mt-3">
                                <div style="background: #f0fdf4; padding: 20px; border-radius: 12px; border-left: 4px solid #10b981;">
                                    <h6 style="color: #059669; margin-bottom: 15px;">
                                        <i data-feather="heart" style="width: 18px; height: 18px;"></i>
                                        Tips Kesehatan Untuk Anda
                                    </h6>
                                    @foreach($relevantTips as $tip)
                                    <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 10px; border-left: 3px solid #10b981;">
                                        <strong style="color: #047857; font-size: 14px;">{{ $tip->title }}</strong>
                                        <p style="font-size: 13px; color: #374151; margin: 8px 0 0 0;">{{ $tip->description }}</p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    // Initialize DataTable
    $(document).ready(function() {
        $('#periodsTable').DataTable({
            "order": [[0, "desc"]],
            "pageLength": 10,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            },
            "columnDefs": [
                { "orderable": false, "targets": 6 }
            ]
        });
    });

    // Delete confirmation function
    function deletePeriod(id) {
        Swal.fire({
            title: 'Hapus Periode?',
            text: 'Apakah Anda yakin ingin menghapus data periode ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection
