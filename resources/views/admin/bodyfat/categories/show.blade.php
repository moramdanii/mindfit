@extends('admin.layout.default')

@section('title', 'Detail Kategori Body Fat - Admin MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="activity"></i> Detail Kategori Body Fat</h4>
                    <a href="{{ route('admin.bodyfat-category.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-muted">Nama Kategori</label>
                            <h4>{{ $category->name }}</h4>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="text-muted">Jenis Kelamin</label>
                            <h4>
                                @if($category->gender == 'M')
                                    <span class="badge" style="background: #3b82f6; color: white;">Laki-laki</span>
                                @else
                                    <span class="badge" style="background: #ec4899; color: white;">Perempuan</span>
                                @endif
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="text-muted">Urutan Tampilan</label>
                            <h4>{{ $category->order }}</h4>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-muted">Persentase Minimum</label>
                            <h4>{{ number_format($category->min_percentage, 2) }}%</h4>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-muted">Persentase Maksimum</label>
                            <h4>
                                @if($category->max_percentage)
                                    {{ number_format($category->max_percentage, 2) }}%
                                @else
                                    <span class="text-info">Tidak terbatas (terbuka)</span>
                                @endif
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="text-muted">Rentang Persentase Lemak Tubuh</label>
                            <h4 class="text-primary">
                                @if($category->max_percentage)
                                    {{ number_format($category->min_percentage, 1) }}% - {{ number_format($category->max_percentage, 1) }}%
                                @else
                                    &gt; {{ number_format($category->min_percentage, 1) }}%
                                @endif
                            </h4>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="form-group">
                    <label class="text-muted">Rekomendasi Olahraga</label>
                    <div class="alert alert-info" style="border-radius: 10px;">
                        {{ $category->exercise_recommendation }}
                    </div>
                </div>

                <div class="form-group">
                    <label class="text-muted">Rekomendasi Nutrisi</label>
                    <div class="alert alert-success" style="border-radius: 10px;">
                        {{ $category->nutrition_recommendation ?? 'Tidak ada rekomendasi nutrisi' }}
                    </div>
                </div>

                <div class="form-group">
                    <label class="text-muted">Deskripsi</label>
                    <div class="alert alert-secondary" style="border-radius: 10px;">
                        {{ $category->description ?? 'Tidak ada deskripsi' }}
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-muted">Dibuat Pada</label>
                            <p>{{ $category->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-muted">Terakhir Diupdate</label>
                            <p>{{ $category->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.bodyfat-category.edit', $category->id) }}"
                       class="btn btn-primary me-2">
                        <i data-feather="edit"></i> Edit
                    </a>
                    <button type="button" class="btn btn-danger" onclick="deleteCategory()">
                        <i data-feather="trash-2"></i> Hapus
                    </button>
                    <form id="delete-form"
                          action="{{ route('admin.bodyfat-category.destroy', $category->id) }}"
                          method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    function deleteCategory() {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Ini akan mengatur category_id menjadi NULL untuk semua tes body fat terkait.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form').submit();
            }
        });
    }
</script>
@endsection
