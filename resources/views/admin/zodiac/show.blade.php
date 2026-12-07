@extends('admin.layout.default')

@section('title', 'Detail Zodiac - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="star"></i> Detail Zodiac</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.zodiac.index') }}" class="btn btn-light btn-sm">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('admin.zodiac.edit', $zodiac->id) }}" class="btn btn-warning btn-sm">
                            <i data-feather="edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteZodiac({{ $zodiac->id }}, '{{ $zodiac->name }}')">
                            <i data-feather="trash-2"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Image & Basic Info -->
            <div class="col-lg-4 col-md-5 mb-4">
                <!-- Zodiac Image Card -->
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-body text-center p-4">
                        @if($zodiac->image)
                            <img src="{{ asset('storage/' . $zodiac->image) }}" alt="{{ $zodiac->name }}"
                                 class="img-fluid mb-3" style="max-width: 200px; border-radius: 15px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);">
                        @else
                            <div style="width: 200px; height: 200px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);">
                                <span style="font-size: 80px; color: white;">{{ $zodiac->symbol }}</span>
                            </div>
                        @endif
                        <h2 class="mb-2" style="font-weight: 700; color: #1f2937;">{{ $zodiac->name }}</h2>
                        <p class="text-muted mb-3" style="font-size: 18px;">{{ $zodiac->symbol }}</p>

                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge" style="background: {{ $zodiac->element == 'Fire' ? '#ef4444' : ($zodiac->element == 'Earth' ? '#84cc16' : ($zodiac->element == 'Air' ? '#06b6d4' : '#3b82f6')) }}; color: white; padding: 8px 16px; font-size: 14px;">
                                {{ $zodiac->element }}
                            </span>
                        </div>

                        <div class="p-3 mt-3" style="background: #f8f9fa; border-radius: 10px;">
                            <div class="row text-center">
                                <div class="col-6 mb-2">
                                    <small class="text-muted d-block">Tanggal Mulai</small>
                                    <strong>{{ \Carbon\Carbon::create(null, $zodiac->start_month, $zodiac->start_day)->format('d M') }}</strong>
                                </div>
                                <div class="col-6 mb-2">
                                    <small class="text-muted d-block">Tanggal Akhir</small>
                                    <strong>{{ \Carbon\Carbon::create(null, $zodiac->end_month, $zodiac->end_day)->format('d M') }}</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Lucky Color</small>
                                    <strong>{{ $zodiac->lucky_color }}</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Lucky Number</small>
                                    <strong>{{ $zodiac->lucky_number }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Detailed Information -->
            <div class="col-lg-8 col-md-7">
                <!-- Description Card -->
                @if($zodiac->description)
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: none; border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0" style="color: #1f2937;"><i data-feather="file-text"></i> Description</h5>
                    </div>
                    <div class="card-body p-4">
                        <p style="line-height: 1.8; color: #4b5563; margin: 0;">{{ $zodiac->description }}</p>
                    </div>
                </div>
                @endif

                <!-- Characteristics Card -->
                @if($zodiac->characteristics)
                <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); border: none; border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0" style="color: #1e40af;"><i data-feather="user"></i> Characteristics</h5>
                    </div>
                    <div class="card-body p-4">
                        <p style="line-height: 1.8; color: #4b5563; margin: 0;">{{ $zodiac->characteristics }}</p>
                    </div>
                </div>
                @endif

                <div class="row">
                    <!-- Strengths Card -->
                    @if($zodiac->strengths)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                            <div class="card-header" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); border: none; border-radius: 15px 15px 0 0;">
                                <h5 class="mb-0" style="color: #065f46;"><i data-feather="check-circle"></i> Strengths</h5>
                            </div>
                            <div class="card-body p-4">
                                <p style="line-height: 1.8; color: #4b5563; margin: 0;">{{ $zodiac->strengths }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Weaknesses Card -->
                    @if($zodiac->weaknesses)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                            <div class="card-header" style="background: linear-gradient(135deg, #fee2e2, #fecaca); border: none; border-radius: 15px 15px 0 0;">
                                <h5 class="mb-0" style="color: #991b1b;"><i data-feather="alert-circle"></i> Weaknesses</h5>
                            </div>
                            <div class="card-body p-4">
                                <p style="line-height: 1.8; color: #4b5563; margin: 0;">{{ $zodiac->weaknesses }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Metadata Card -->
                <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #fef3c7, #fde68a); border: none; border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0" style="color: #78350f;"><i data-feather="info"></i> Metadata</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block">Created At</small>
                                <strong>{{ \Carbon\Carbon::parse($zodiac->created_at)->format('d M Y, H:i') }}</strong>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block">Updated At</small>
                                <strong>{{ \Carbon\Carbon::parse($zodiac->updated_at)->format('d M Y, H:i') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="delete-form-{{ $zodiac->id }}" action="{{ route('admin.zodiac.destroy', $zodiac->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
    feather.replace();

    function deleteZodiac(id, name) {
        Swal.fire({
            title: 'Hapus Zodiac?',
            text: "Apakah Anda yakin ingin menghapus zodiac '" + name + "'?",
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
