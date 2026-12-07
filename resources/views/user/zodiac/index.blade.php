@extends('user.layout.default')

@section('title', 'Zodiac - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #6fa8ff">
                <h4 class="mb-0 text-white"><i data-feather="star"></i> Cek Zodiak Anda</h4>
            </div>
            <div class="card-body" style="padding: 30px;">
                <p class="lead mb-4">Pilih cara untuk mengecek zodiak Anda:</p>

                <div class="row">
                    <!-- Option 1: My Account -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100" style="border: 2px solid #6fa8ff; border-radius: 15px; transition: all 0.3s;">
                            <div class="card-body text-center" style="padding: 30px;">
                                <div style="font-size: 48px; color: #6fa8ff; margin-bottom: 20px;">
                                    <i data-feather="user"></i>
                                </div>
                                <h5 class="mb-3"><strong>Zodiak Saya</strong></h5>
                                <p class="text-muted mb-3">Cek zodiak berdasarkan tanggal lahir akun Anda</p>

                                @if($userZodiac)
                                    <div class="alert alert-info mb-3" style="border-radius: 10px; background-color: #d2e4ff">
                                        <strong>Preview:</strong> {{ $userZodiac->symbol }} {{ $userZodiac->name }}
                                    </div>
                                @endif



                                <form action="{{ route('user.zodiac.check-my') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg" style="background-color: #6fa8ff; color:white; border: none; margin-top:10%" >
                                        <i data-feather="check-circle"></i> Cek Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Option 2: Custom Date -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100" style="border: 2px solid #FF6B6B; border-radius: 15px; transition: all 0.3s;">
                            <div class="card-body text-center" style="padding: 30px;">
                                <div style="font-size: 48px; color: #FF6B6B; margin-bottom: 20px;">
                                    <i data-feather="calendar"></i>
                                </div>
                                <h5 class="mb-3"><strong>Zodiak Kustom</strong></h5>
                                <p class="text-muted mb-3">Cek zodiak berdasarkan tanggal lahir yang Anda pilih</p>

                                <div class="alert alert-warning mb-3" style="border-radius: 10px; color:#FF6B6B">
                                    <small>Cocok untuk cek zodiak teman/keluarga!</small>
                                </div>

                                <a href="{{ route('user.zodiac.custom') }}" class="btn btn-lg pilih-tanggal-btn" style="background-color: #FF6B6B; color: white; border: none; margin-top:10%">
                                    <i data-feather="arrow-right"></i> Pilih Tanggal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="alert" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); border: none; border-radius: 15px; color: #065f46;">
                    <div class="d-flex align-items-center justify-content-between flex-column flex-md-row">
                        <div class="d-flex align-items-center mb-2 mb-md-0">
                            <i data-feather="gift" style="width: 24px; height: 24px; margin-right: 15px;"></i>
                            <div>
                                <strong>Cek Zodiak 100% GRATIS!</strong>
                                <p class="mb-0 small">Tidak ada biaya token untuk cek zodiak</p>
                            </div>
                        </div>
                        <a href="{{ route('user.zodiac.all') }}" class="btn btn-success btn-sm all-btn" style="color: #065f46;">
                            <i data-feather="list"></i> Lihat Semua Zodiak
                        </a>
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

    .pilih-tanggal-btn {
        transition: all 0.3s ease;
    }

    .pilih-tanggal-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(201, 70, 10, 0.4);
    }

    .pilih-tanggal-btn:active {
        transform: translateY(-1px);
    }

    .all-btn {
        transition: all 0.3s ease;
    }

    .all-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(10, 201, 105, 0.4);
    }

    .all-btn:active {
        transform: translateY(-1px);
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
