@extends('user.layout.default')

@section('title', 'Custom Zodiac Check - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background:#6fa8ff; border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="calendar"></i> Cek Zodiak Kustom</h4>
                    <a href="{{ route('user.zodiac.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body" style="padding: 40px;">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <form action="{{ route('user.zodiac.check-custom') }}" method="POST">
                            @csrf

                            <div class="text-center mb-4">
                                <div style="font-size: 64px; color:#6fa8ff; margin-bottom: 20px;">
                                    <i class="fa-solid fa-star-and-crescent"></i>
                                </div>
                                <h5>Masukkan Tanggal Lahir</h5>
                                <p class="text-muted">Pilih bulan dan tanggal untuk mengetahui zodiaknya</p>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label for="birth_month" class="form-label"><strong>Bulan Lahir</strong> <span class="text-danger">*</span></label>
                                    <select class="form-control @error('birth_month') is-invalid @enderror"
                                            id="birth_month" name="birth_month" required style="padding: 12px; border-radius: 10px;">
                                        <option value="">Pilih Bulan</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ old('birth_month') == $i ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create()->locale('id')->month($i)->translatedformat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('birth_month')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="birth_day" class="form-label"><strong>Tanggal</strong> <span class="text-danger">*</span></label>
                                    <select class="form-control @error('birth_day') is-invalid @enderror"
                                            id="birth_day" name="birth_day" required style="padding: 12px; border-radius: 10px;">
                                        <option value="">Pilih Tanggal</option>
                                        @for($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}" {{ old('birth_day') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    @error('birth_day')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="alert" style="background: #d1fae5; border: 1px solid #10b981; border-radius: 10px;">
                                <div class="d-flex align-items-center">
                                    <i data-feather="gift" style="color: #059669; width: 24px; height: 24px; margin-right: 10px;"></i>
                                    <div>
                                        <strong>100% GRATIS!</strong><br>
                                        <small>Tidak ada biaya token untuk cek zodiak</small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-lg text-white"
                                        style="background: #6fa8ff; border: none; padding: 15px; border-radius: 10px;">
                                    <i data-feather="check-circle"></i> Cek Zodiak Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                confirmButtonColor: '#ef4444'
            });
        });
    </script>
@endif
@endsection

@section('scripts')
<script>
    feather.replace();
</script>

<style>
    /* Hover effects for buttons */
    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .btn:active {
        transform: translateY(-1px);
    }

    /* Form controls hover */
    .form-control:focus {
        border-color: #64ceff;
        box-shadow: 0 0 0 0.2rem rgba(240, 147, 251, 0.25);
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


@endsection
