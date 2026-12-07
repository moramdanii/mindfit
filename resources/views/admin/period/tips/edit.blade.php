@extends('admin.layout.default')

@section('title', 'Edit Tips Kesehatan')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="edit"></i> Edit Tips Kesehatan</h4>
                    <a href="{{ route('admin.period.tips.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.period.tips.update', $tip->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Form Card -->
            <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; padding: 15px 20px;">
                    <h5 class="mb-0 text-white"><i data-feather="edit-3"></i> Informasi Tips</h5>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Judul Tips <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title', $tip->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control @error('category') is-invalid @enderror"
                                    id="category" name="category" required>
                                <option value="">Pilih Kategori</option>
                                <option value="umum" {{ old('category', $tip->category) == 'umum' ? 'selected' : '' }}>Umum</option>
                                <option value="sebelum_periode" {{ old('category', $tip->category) == 'sebelum_periode' ? 'selected' : '' }}>Sebelum Periode</option>
                                <option value="saat_periode" {{ old('category', $tip->category) == 'saat_periode' ? 'selected' : '' }}>Saat Periode</option>
                                <option value="setelah_periode" {{ old('category', $tip->category) == 'setelah_periode' ? 'selected' : '' }}>Setelah Periode</option>
                                <option value="telat_periode" {{ old('category', $tip->category) == 'telat_periode' ? 'selected' : '' }}>Periode Tidak Teratur</option>
                                <option value="nyeri_haid" {{ old('category', $tip->category) == 'nyeri_haid' ? 'selected' : '' }}>Nyeri Haid</option>
                                <option value="makanan" {{ old('category', $tip->category) == 'makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="olahraga" {{ old('category', $tip->category) == 'olahraga' ? 'selected' : '' }}>Olahraga</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Deskripsi Tips <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4" required>{{ old('description', $tip->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="order" class="form-label">Urutan Tampilan</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror"
                                   id="order" name="order" value="{{ old('order', $tip->order) }}" min="0">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Semakin kecil angka, semakin atas posisinya</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="is_active"
                                       name="is_active" value="1" {{ old('is_active', $tip->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                <div class="card-body text-end" style="padding: 20px;">
                    <a href="{{ route('admin.period.tips.index') }}" class="btn btn-secondary me-2">
                        <i data-feather="x"></i> Batal
                    </a>
                    <button type="submit" class="btn text-white" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                        <i data-feather="save"></i> Update Tips
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();
</script>
@endsection
