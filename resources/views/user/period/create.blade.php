@extends('user.layout.default')

@section('title', 'Tambah Periode Baru')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #ec4899; border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="plus-circle"></i> Tambah Periode Baru</h4>
                    <a href="{{ route('user.period.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px; border: none; box-shadow: 0 3px 10px rgba(239, 68, 68, 0.2);">
                <i data-feather="alert-circle" style="width: 20px; height: 20px;"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($ongoingPeriod)
            <div class="alert alert-warning" style="border-radius: 10px;">
                <h5><i data-feather="alert-triangle"></i> Periode Sedang Berlangsung</h5>
                <p class="mb-0">Anda bisa menambah/ubah detail (gejala, intensitas, catatan) di sini. Jika sudah selesai, isi tanggal selesai.</p>
            </div>

            <form action="{{ route('user.period.update', $ongoingPeriod->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: none; border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0" style="color: #1f2937;"><i data-feather="edit-3"></i> Update Detail Periode</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai Haid</label>
                            <input type="date" class="form-control" value="{{ \Carbon\Carbon::parse($ongoingPeriod->start_date)->format('Y-m-d') }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Selesai Haid <small class="text-muted">(isi jika sudah selesai)</small></label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date', $ongoingPeriod->end_date ? \Carbon\Carbon::parse($ongoingPeriod->end_date)->format('Y-m-d') : '') }}" max="{{ now()->format('Y-m-d') }}">
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Intensitas Aliran</label>
                            <select name="flow_intensity" class="form-select @error('flow_intensity') is-invalid @enderror">
                                @php $currentIntensity = old('flow_intensity', $ongoingPeriod->flow_intensity); @endphp
                                <option value="">- Pilih -</option>
                                <option value="ringan" {{ $currentIntensity == 'ringan' ? 'selected' : '' }}>Ringan</option>
                                <option value="sedang" {{ $currentIntensity == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="berat" {{ $currentIntensity == 'berat' ? 'selected' : '' }}>Berat</option>
                            </select>
                            @error('flow_intensity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gejala yang Dialami</label>
                            @php
                                $selectedSymptoms = old('symptoms', is_array($ongoingPeriod->symptoms) ? $ongoingPeriod->symptoms : []);
                            @endphp
                            <div class="row">
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_cramps" name="symptoms[]" value="cramps" {{ in_array('cramps', $selectedSymptoms ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="symptom_cramps">Kram Perut</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_headache" name="symptoms[]" value="headache" {{ in_array('headache', $selectedSymptoms ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="symptom_headache">Sakit Kepala</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_mood" name="symptoms[]" value="mood_swings" {{ in_array('mood_swings', $selectedSymptoms ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="symptom_mood">Mood Swings</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_fatigue" name="symptoms[]" value="fatigue" {{ in_array('fatigue', $selectedSymptoms ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="symptom_fatigue">Kelelahan</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_bloating" name="symptoms[]" value="bloating" {{ in_array('bloating', $selectedSymptoms ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="symptom_bloating">Kembung</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_backpain" name="symptoms[]" value="back_pain" {{ in_array('back_pain', $selectedSymptoms ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="symptom_backpain">Sakit Punggung</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Catatan tambahan (opsional)">{{ old('notes', $ongoingPeriod->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer" style="background: #f9fafb; border: none; border-radius: 0 0 15px 15px;">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                            <i data-feather="save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('user.period.index') }}" class="btn btn-secondary" style="border-radius: 10px;">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </form>
        @else
            <!-- Info Alert -->
            <div class="alert alert-info mb-3" style="border-radius: 10px; border: none; box-shadow: 0 3px 10px rgba(59, 130, 246, 0.2);">
                <div class="d-flex align-items-start">
                    <i data-feather="info" style="width: 20px; height: 20px; margin-right: 10px; flex-shrink: 0; margin-top: 3px;"></i>
                    <div>
                        <strong>Informasi</strong><br>
                        <small>
                            Fitur ini menggunakan <strong>1 token</strong> per pencatatan.
                            Token Anda saat ini: <strong class="text-primary">{{ auth()->user()->free_tokens }}</strong>
                        </small>
                    </div>
                </div>
            </div>

            <form action="{{ route('user.period.store') }}" method="POST">
                @csrf
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: none; border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0" style="color: #1f2937;"><i data-feather="edit-3"></i> Form Periode</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai Haid <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Selesai Haid <small class="text-muted">(kosongkan jika masih berlangsung)</small></label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date') }}" max="{{ now()->format('Y-m-d') }}">
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Intensitas Aliran</label>
                            <select name="flow_intensity" class="form-select @error('flow_intensity') is-invalid @enderror">
                                <option value="">- Pilih -</option>
                                <option value="ringan" {{ old('flow_intensity') == 'ringan' ? 'selected' : '' }}>Ringan</option>
                                <option value="sedang" {{ old('flow_intensity') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="berat" {{ old('flow_intensity') == 'berat' ? 'selected' : '' }}>Berat</option>
                            </select>
                            @error('flow_intensity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gejala yang Dialami</label>
                            <div class="row">
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_cramps" name="symptoms[]" value="cramps">
                                        <label class="form-check-label" for="symptom_cramps">Kram Perut</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_headache" name="symptoms[]" value="headache">
                                        <label class="form-check-label" for="symptom_headache">Sakit Kepala</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_mood" name="symptoms[]" value="mood_swings">
                                        <label class="form-check-label" for="symptom_mood">Mood Swings</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_fatigue" name="symptoms[]" value="fatigue">
                                        <label class="form-check-label" for="symptom_fatigue">Kelelahan</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_bloating" name="symptoms[]" value="bloating">
                                        <label class="form-check-label" for="symptom_bloating">Kembung</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="symptom_backpain" name="symptoms[]" value="back_pain">
                                        <label class="form-check-label" for="symptom_backpain">Sakit Punggung</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                      placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer" style="background: #f9fafb; border: none; border-radius: 0 0 15px 15px;">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                            <i data-feather="save"></i> Simpan
                        </button>
                        <a href="{{ route('user.period.index') }}" class="btn btn-secondary" style="border-radius: 10px;">
                            <i data-feather="x"></i> Batal
                        </a>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
<style>
    .btn-primary {
    background: #ec4899 !important;
    color:#ffffff !important;
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    transition: all 0.3s ease;
    }
    .btn-primary:hover {
    box-shadow: 0 5px 15px rgba(234, 102, 102, 0.3);
    transform: translateY(-2px);
    }

    .btn-secondary {
    background: #ec4899 !important;
    color:#ffffff !important;
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    transition: all 0.3s ease;
    }
    .btn-secondary:hover {
    box-shadow: 0 5px 15px rgba(234, 102, 102, 0.3);
    transform: translateY(-2px);
    }
    /* Card hover effects */
    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12) !important;
    }
</style>
@endsection
