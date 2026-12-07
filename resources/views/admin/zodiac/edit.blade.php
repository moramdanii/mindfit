@extends('admin.layout.default')

@section('title', 'Edit Zodiac - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="edit"></i> Edit Zodiac: {{ $zodiac->name }}</h4>
                    <a href="{{ route('admin.zodiac.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.zodiac.update', $zodiac->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Left Column: Basic Info -->
                <div class="col-lg-6 mb-4">
                    <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                        <div class="card-header" style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: none; border-radius: 15px 15px 0 0;">
                            <h5 class="mb-0" style="color: #1f2937;"><i data-feather="info"></i> Informasi Dasar</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Zodiac <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $zodiac->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="symbol" class="form-label fw-semibold">Symbol <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('symbol') is-invalid @enderror" id="symbol" name="symbol" value="{{ old('symbol', $zodiac->symbol) }}" placeholder="♒" required>
                                @error('symbol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="element" class="form-label fw-semibold">Element <span class="text-danger">*</span></label>
                                <select class="form-select @error('element') is-invalid @enderror" id="element" name="element" required>
                                    <option value="">Pilih Element</option>
                                    <option value="Fire" {{ old('element', $zodiac->element) == 'Fire' ? 'selected' : '' }}>Fire</option>
                                    <option value="Earth" {{ old('element', $zodiac->element) == 'Earth' ? 'selected' : '' }}>Earth</option>
                                    <option value="Air" {{ old('element', $zodiac->element) == 'Air' ? 'selected' : '' }}>Air</option>
                                    <option value="Water" {{ old('element', $zodiac->element) == 'Water' ? 'selected' : '' }}>Water</option>
                                </select>
                                @error('element')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="lucky_color" class="form-label fw-semibold">Lucky Color <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('lucky_color') is-invalid @enderror" id="lucky_color" name="lucky_color" value="{{ old('lucky_color', $zodiac->lucky_color) }}" placeholder="Blue" required>
                                    @error('lucky_color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="lucky_number" class="form-label fw-semibold">Lucky Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('lucky_number') is-invalid @enderror" id="lucky_number" name="lucky_number" value="{{ old('lucky_number', $zodiac->lucky_number) }}" placeholder="4, 7" required>
                                    @error('lucky_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <!-- Right Column: Date Range -->
                <div class="col-lg-6 mb-4">
                    <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                        <div class="card-header" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); border: none; border-radius: 15px 15px 0 0;">
                            <h5 class="mb-0" style="color: #1e40af;"><i data-feather="calendar"></i> Rentang Tanggal</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_month" class="form-label fw-semibold">Bulan Mulai <span class="text-danger">*</span></label>
                                    <select class="form-select @error('start_month') is-invalid @enderror" id="start_month" name="start_month" required>
                                        <option value="">Pilih Bulan</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ old('start_month', $zodiac->start_month) == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($i)->format('F') }}</option>
                                        @endfor
                                    </select>
                                    @error('start_month')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="start_day" class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <select class="form-select @error('start_day') is-invalid @enderror" id="start_day" name="start_day" required>
                                        <option value="">Pilih Tanggal</option>
                                        @for($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}" {{ old('start_day', $zodiac->start_day) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    @error('start_day')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="end_month" class="form-label fw-semibold">Bulan Akhir <span class="text-danger">*</span></label>
                                    <select class="form-select @error('end_month') is-invalid @enderror" id="end_month" name="end_month" required>
                                        <option value="">Pilih Bulan</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ old('end_month', $zodiac->end_month) == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($i)->format('F') }}</option>
                                        @endfor
                                    </select>
                                    @error('end_month')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="end_day" class="form-label fw-semibold">Tanggal Akhir <span class="text-danger">*</span></label>
                                    <select class="form-select @error('end_day') is-invalid @enderror" id="end_day" name="end_day" required>
                                        <option value="">Pilih Tanggal</option>
                                        @for($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}" {{ old('end_day', $zodiac->end_day) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    @error('end_day')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Section -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                        <div class="card-header" style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: none; border-radius: 15px 15px 0 0;">
                            <h5 class="mb-0" style="color: #1f2937;"><i data-feather="file-text"></i> Deskripsi & Detail</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Deskripsi umum tentang zodiac ini..." required>{{ old('description', $zodiac->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="characteristics" class="form-label fw-semibold">Characteristics <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('characteristics') is-invalid @enderror" id="characteristics" name="characteristics" rows="3" placeholder="Karakteristik utama..." required>{{ old('characteristics', $zodiac->characteristics) }}</textarea>
                                @error('characteristics')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="strengths" class="form-label fw-semibold">Strengths <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('strengths') is-invalid @enderror" id="strengths" name="strengths" rows="3" placeholder="Kelebihan..." required>{{ old('strengths', $zodiac->strengths) }}</textarea>
                                    @error('strengths')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="weaknesses" class="form-label fw-semibold">Weaknesses <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('weaknesses') is-invalid @enderror" id="weaknesses" name="weaknesses" rows="3" placeholder="Kelemahan..." required>{{ old('weaknesses', $zodiac->weaknesses) }}</textarea>
                                    @error('weaknesses')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                        <div class="card-body p-4 text-end">
                            <a href="{{ route('admin.zodiac.index') }}" class="btn btn-secondary btn-lg me-2">
                                <i data-feather="x"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none;">
                                <i data-feather="save"></i> Update Zodiac
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    // Image preview
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').style.display = 'block';
                document.getElementById('preview-img').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
