@extends('admin.layout.default')

@section('title', 'Edit Tipe MBTI - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="edit"></i> Edit Tipe MBTI - {{ $mbtiType->type }}</h4>
                    <a href="{{ route('admin.mbti-types.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.mbti-types.update', $mbtiType->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Tipe MBTI <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">-- Pilih Tipe MBTI --</option>
                                <option value="ISTJ" {{ old('type', $mbtiType->type) == 'ISTJ' ? 'selected' : '' }}>ISTJ - The Inspector</option>
                                <option value="ISFJ" {{ old('type', $mbtiType->type) == 'ISFJ' ? 'selected' : '' }}>ISFJ - The Protector</option>
                                <option value="INFJ" {{ old('type', $mbtiType->type) == 'INFJ' ? 'selected' : '' }}>INFJ - The Counselor</option>
                                <option value="INTJ" {{ old('type', $mbtiType->type) == 'INTJ' ? 'selected' : '' }}>INTJ - The Mastermind</option>
                                <option value="ISTP" {{ old('type', $mbtiType->type) == 'ISTP' ? 'selected' : '' }}>ISTP - The Craftsman</option>
                                <option value="ISFP" {{ old('type', $mbtiType->type) == 'ISFP' ? 'selected' : '' }}>ISFP - The Composer</option>
                                <option value="INFP" {{ old('type', $mbtiType->type) == 'INFP' ? 'selected' : '' }}>INFP - The Healer</option>
                                <option value="INTP" {{ old('type', $mbtiType->type) == 'INTP' ? 'selected' : '' }}>INTP - The Architect</option>
                                <option value="ESTP" {{ old('type', $mbtiType->type) == 'ESTP' ? 'selected' : '' }}>ESTP - The Dynamo</option>
                                <option value="ESFP" {{ old('type', $mbtiType->type) == 'ESFP' ? 'selected' : '' }}>ESFP - The Performer</option>
                                <option value="ENFP" {{ old('type', $mbtiType->type) == 'ENFP' ? 'selected' : '' }}>ENFP - The Champion</option>
                                <option value="ENTP" {{ old('type', $mbtiType->type) == 'ENTP' ? 'selected' : '' }}>ENTP - The Visionary</option>
                                <option value="ESTJ" {{ old('type', $mbtiType->type) == 'ESTJ' ? 'selected' : '' }}>ESTJ - The Supervisor</option>
                                <option value="ESFJ" {{ old('type', $mbtiType->type) == 'ESFJ' ? 'selected' : '' }}>ESFJ - The Provider</option>
                                <option value="ENFJ" {{ old('type', $mbtiType->type) == 'ENFJ' ? 'selected' : '' }}>ENFJ - The Teacher</option>
                                <option value="ENTJ" {{ old('type', $mbtiType->type) == 'ENTJ' ? 'selected' : '' }}>ENTJ - The Commander</option>
                            </select>
                            <small class="text-muted">Pilih salah satu dari 16 tipe kepribadian MBTI</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Tipe <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $mbtiType->name) }}" required placeholder="The Protector, The Architect, dll">
                            <small class="text-muted">Nama deskriptif untuk tipe ini</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tagline" class="form-label">Tagline</label>
                        <input type="text" class="form-control" id="tagline" name="tagline" value="{{ old('tagline', $mbtiType->tagline) }}" placeholder="Tagline singkat untuk tipe ini">
                        <small class="text-muted">Kalimat singkat yang menggambarkan tipe ini</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="5" required placeholder="Deskripsi lengkap tentang tipe kepribadian ini">{{ old('description', $mbtiType->description) }}</textarea>
                        <small class="text-muted">Jelaskan karakteristik utama tipe kepribadian ini</small>
                    </div>

                    <div class="mb-3">
                        <label for="strengths" class="form-label">Kelebihan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="strengths" name="strengths" rows="4" required placeholder="Pisahkan setiap kelebihan dengan enter/baris baru">{{ old('strengths', $mbtiType->strengths) }}</textarea>
                        <small class="text-muted">Pisahkan setiap kelebihan dengan enter (baris baru)</small>
                    </div>

                    <div class="mb-3">
                        <label for="weaknesses" class="form-label">Kelemahan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="weaknesses" name="weaknesses" rows="4" required placeholder="Pisahkan setiap kelemahan dengan enter/baris baru">{{ old('weaknesses', $mbtiType->weaknesses) }}</textarea>
                        <small class="text-muted">Pisahkan setiap kelemahan dengan enter (baris baru)</small>
                    </div>

                    <div class="mb-3">
                        <label for="recommended_careers" class="form-label">Rekomendasi Karir <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="recommended_careers" name="recommended_careers" rows="3" required placeholder="Pisahkan setiap karir dengan koma">{{ old('recommended_careers', $mbtiType->recommended_careers) }}</textarea>
                        <small class="text-muted">Pisahkan setiap karir dengan koma (contoh: Software Engineer, Data Analyst, Teacher)</small>
                    </div>

                    <div class="mb-3">
                        <label for="img" class="form-label">Gambar/Icon</label>
                        @if($mbtiType->img)
                            <div class="mb-2">
                                <img src="{{ asset($mbtiType->img) }}" alt="{{ $mbtiType->type }}" style="max-width: 150px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <p class="text-muted small mt-1">Gambar saat ini</p>
                            </div>
                        @endif
                        <input type="file" class="form-control" id="img" name="img" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah gambar</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.mbti-types.index') }}" class="btn btn-secondary">
                            <i data-feather="x"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i data-feather="save"></i> Update
                        </button>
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
