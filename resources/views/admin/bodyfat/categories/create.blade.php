@extends('admin.layout.default')

@section('title', 'Tambah Kategori Body Fat - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="activity"></i> Tambah Kategori Body Fat</h4>
                    <a href="{{ route('admin.bodyfat-category.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.bodyfat-category.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Normal" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="gender">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-control @error('gender') is-invalid @enderror"
                                        id="gender" name="gender" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="order">Urutan Tampilan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror"
                                       id="order" name="order" value="{{ old('order', 1) }}" min="0" required>
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="min_percentage">Persentase Minimum (%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01"
                                       class="form-control @error('min_percentage') is-invalid @enderror"
                                       id="min_percentage" name="min_percentage"
                                       value="{{ old('min_percentage') }}" min="0" max="100" placeholder="Contoh: 10" required>
                                @error('min_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="max_percentage">Persentase Maksimum (%)</label>
                                <input type="number" step="0.01"
                                       class="form-control @error('max_percentage') is-invalid @enderror"
                                       id="max_percentage" name="max_percentage"
                                       value="{{ old('max_percentage') }}" min="0" max="100" placeholder="Contoh: 21">
                                <small class="form-text text-muted">Kosongkan untuk rentang terbuka (contoh: >25%)</small>
                                @error('max_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="exercise_recommendation">Rekomendasi Olahraga <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('exercise_recommendation') is-invalid @enderror"
                                  id="exercise_recommendation" name="exercise_recommendation"
                                  rows="4" placeholder="Masukkan rekomendasi olahraga..." required>{{ old('exercise_recommendation') }}</textarea>
                        @error('exercise_recommendation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nutrition_recommendation">Rekomendasi Nutrisi</label>
                        <textarea class="form-control @error('nutrition_recommendation') is-invalid @enderror"
                                  id="nutrition_recommendation" name="nutrition_recommendation"
                                  rows="4" placeholder="Masukkan rekomendasi nutrisi...">{{ old('nutrition_recommendation') }}</textarea>
                        @error('nutrition_recommendation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description"
                                  rows="3" placeholder="Masukkan deskripsi kategori...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i data-feather="save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.bodyfat-category.index') }}" class="btn btn-light">Batal</a>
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
