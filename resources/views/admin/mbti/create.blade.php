@extends('admin.layout.default')

@section('title', 'Tambah Pertanyaan MBTI - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="plus-circle"></i> Tambah Pertanyaan MBTI</h4>
                    <a href="{{ route('admin.mbti-questions.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.mbti-questions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="question" class="form-control @error('question') is-invalid @enderror" rows="3" placeholder="Masukkan pertanyaan MBTI..." required>{{ old('question') }}</textarea>
                        @error('question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Dimensi <span class="text-danger">*</span></label>
                            <select name="dimension" class="form-select @error('dimension') is-invalid @enderror" required>
                                <option value="">-- Pilih Dimensi --</option>
                                <option value="EI" {{ old('dimension') == 'EI' ? 'selected' : '' }}>EI (Extraversion/Introversion)</option>
                                <option value="SN" {{ old('dimension') == 'SN' ? 'selected' : '' }}>SN (Sensing/Intuition)</option>
                                <option value="TF" {{ old('dimension') == 'TF' ? 'selected' : '' }}>TF (Thinking/Feeling)</option>
                                <option value="JP" {{ old('dimension') == 'JP' ? 'selected' : '' }}>JP (Judging/Perceiving)</option>
                            </select>
                            @error('dimension')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Arah Pertanyaan <span class="text-danger">*</span></label>
                            <select name="direction" class="form-select @error('direction') is-invalid @enderror" required>
                                <option value="">-- Pilih Arah --</option>
                                <option value="positive" {{ old('direction') == 'positive' ? 'selected' : '' }}>Positive (Score langsung)</option>
                                <option value="negative" {{ old('direction') == 'negative' ? 'selected' : '' }}>Negative (Score dibalik)</option>
                            </select>
                            @error('direction')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-info" style="border-radius: 10px;">
                        <i data-feather="info" style="width: 16px; height: 16px;"></i>
                        <strong>Catatan:</strong>
                        <ul class="mb-0 mt-2">
                            <li><strong>Positive:</strong> Jawaban "Sangat Setuju" mendukung huruf pertama dimensi (E, S, T, J)</li>
                            <li><strong>Negative:</strong> Jawaban "Sangat Setuju" mendukung huruf kedua dimensi (I, N, F, P)</li>
                        </ul>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i data-feather="save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.mbti-questions.index') }}" class="btn btn-secondary">
                            <i data-feather="x"></i> Batal
                        </a>
                    </div>
                </form>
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

@section('scripts')
<script>
    feather.replace();
</script>
@endsection
