@extends('user.layout.default')

@section('title', 'Dashboard - MindFit')

@section('content')
<div class="row mb-4 align-items-start" style="margin-top: 20px;">
    {{-- Kolom Kiri: Gambar Gender --}}
    <div class="col-lg-3 col-md-4 col-12 text-center mb-3 mb-md-0">
        @php
            $gender = Auth::user()->gender;
            $img = ($gender === 'M' || $gender === 'Male')
                    ? 'M.png'
                    : (($gender === 'F' || $gender === 'Female') ? 'F.png' : 'M.png');
        @endphp

        <img src="{{ asset('assets/img/dashboard/'.$img) }}"
             alt="User Anatomy"
             class="img-fluid anatomy-image"
             style="max-width: 100%; height: auto; opacity: 0.95;">
    </div>

    {{-- Kolom Kanan: Welcome & Quick Stats --}}
    <div class="col-lg-9 col-md-8 col-12">
        {{-- Welcome Card --}}
        <div class="card mb-3" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-body" style="background-color: #6fa8ff; padding: 30px;">
                <div class="d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h3 class="mb-2">Halo, {{ Auth::user()->name }}! 👋</h3>
                        <p class="mb-0 opacity-75">Selamat datang di dashboard MindFit Anda</p>
                    </div>
                    <div class="text-end">
                        <div style="font-size: 14px; opacity: 0.9;">Token Tersedia</div>
                        <div style="font-size: 32px; font-weight: bold;">{{ Auth::user()->free_tokens ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Stats Cards --}}
        <div class="row g-3">
            <div class="col-md-4 col-sm-6">
                <div class="card h-100" style="border: none; box-shadow: 0 3px 15px rgba(102, 126, 234, 0.15); border-radius: 15px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(102, 126, 234, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 15px rgba(102, 126, 234, 0.15)'">
                    <div class="card-body text-center" style="padding: 25px;">
                        <div class="mb-3" style="width: 60px; height: 60px; margin: 0 auto; border-radius: 50%; background: linear-gradient(135deg, #FF6B6B); display: flex; align-items: center; justify-content: center;">
                            <i data-feather="star" style="color: white; width: 30px; height: 30px;"></i>
                        </div>
                        <h3 class="mb-2" style="color: #FF6B6B; font-weight: bold;">{{ Auth::user()->histories()->where('feature_type', 'zodiac')->count() }}</h3>
                        <p class="mb-0 text-muted">Cek Zodiak</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card h-100" style="border: none; box-shadow: 0 3px 15px rgba(16, 185, 129, 0.15); border-radius: 15px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(16, 185, 129, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 15px rgba(16, 185, 129, 0.15)'">
                    <div class="card-body text-center" style="padding: 25px;">
                        <div class="mb-3" style="width: 60px; height: 60px; margin: 0 auto; border-radius: 50%; background-color: #4F8CFF;  display: flex; align-items: center; justify-content: center;">
                            <i data-feather="clock" style="color: white; width: 30px; height: 30px;"></i>
                        </div>
                        <h3 class="mb-2" style="color: #4F8CFF; font-weight: bold;">{{ Auth::user()->histories()->count() }}</h3>
                        <p class="mb-0 text-muted">Jumlah Riwayat</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card h-100" style="border: none; box-shadow: 0 3px 15px rgba(245, 158, 11, 0.15); border-radius: 15px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(245, 158, 11, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 15px rgba(245, 158, 11, 0.15)'">
                    <div class="card-body text-center" style="padding: 25px;">
                        <div class="mb-3" style="width: 60px; height: 60px; margin: 0 auto; border-radius: 50%; background-color: #FFD966; display: flex; align-items: center; justify-content: center;">
                            <i data-feather="calendar" style="color: white; width: 30px; height: 30px;"></i>
                        </div>
                        <h3 class="mb-2" style="color:#FFD966; font-weight: bold;">{{ \Carbon\Carbon::parse(Auth::user()->birthdate)->age }}</h3>
                        <p class="mb-0 text-muted">Tahun</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                @php
                    $testimonial = Auth::user()->testimonial;
                @endphp
                <div class="card h-100" style="border: none; box-shadow: 0 3px 15px rgba(139, 92, 246, 0.15); border-radius: 15px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(139, 92, 246, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 15px rgba(139, 92, 246, 0.15)'">
                    <div class="card-body text-center" style="padding: 25px;">
                        <div class="mb-3" style="width: 60px; height: 60px; margin: 0 auto; border-radius: 50%; background-color: #7B6CFF; display: flex; align-items: center; justify-content: center;">
                            <i data-feather="message-square" style="color: white; width: 30px; height: 30px;"></i>
                        </div>
                        @if($testimonial)
                            <div class="mb-2">
                                @if($testimonial->is_approved)
                                    <i data-feather="check-circle" style="color: #10b981; width: 40px; height: 40px;"></i>
                                @else
                                    <i data-feather="clock" style="color: #7B6CFF; width: 40px; height: 40px;"></i>
                                @endif
                            </div>
                            <p class="mb-0 fw-bold" style="color: {{ $testimonial->is_approved ? '#7B6CFF' : '#f59e0b' }};">
                                {{ $testimonial->is_approved ? 'Disetujui' : 'Tertunda' }}
                            </p>
                        @else
                            <div class="mb-2">
                                <i data-feather="x-circle" style="color: #6b7280; width: 40px; height: 40px;"></i>
                            </div>
                            <p class="mb-0 text-muted">Belum Ada</p>
                        @endif
                        <p class="mb-0 text-muted mt-1" style="font-size: 13px;">Ulasan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- <div class="row">
    <div class="col-sm-12 col-xl-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Your Profile</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Full Name:</strong> {{ Auth::user()->name }}</p>
                        <p><strong>Username:</strong> {{ Auth::user()->username }}</p>
                        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Gender:</strong> {{ Auth::user()->gender == 'M' ? 'Male' : 'Female' }}</p>
                        <p><strong>Birthdate:</strong> {{ \Carbon\Carbon::parse(Auth::user()->birthdate)->format('d M Y') }}</p>
                        <p><strong>Age:</strong> {{ \Carbon\Carbon::parse(Auth::user()->birthdate)->age }} years old</p>
                    </div>
                </div>
                <hr>
                <a href="#" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-xl-4">
        <div class="card stat-widget">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-primary text-primary">
                                <i data-feather="star"></i>
                            </div>
                            <div class="tr-text">
                                <a href="{{ route('zodiac.index') }}"><h4>Check Zodiac</h4></a>
                                <p>Discover your zodiac sign</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-info text-info">
                                <i data-feather="clock"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>View History</h4></a>
                                <p>Your zodiac check history</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-success text-success">
                                <i data-feather="user"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>Edit Profile</h4></a>
                                <p>Update your information</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-warning text-warning">
                                <i data-feather="settings"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>Settings</h4></a>
                                <p>Account settings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

@if(Auth::user()->zodiac)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">About Your Zodiac: {{ Auth::user()->zodiac->name }}</h5>
                <div class="row">
                    <div class="col-md-8">
                        <p><strong>Element:</strong> {{ Auth::user()->zodiac->element }}</p>
                        <p><strong>Date Range:</strong> {{ Auth::user()->zodiac->start_date }} - {{ Auth::user()->zodiac->end_date }}</p>
                        <p><strong>Description:</strong></p>
                        <p>{{ Auth::user()->zodiac->description ?? 'No description available.' }}</p>
                    </div>
                    <div class="col-md-4 text-center">
                        @if(Auth::user()->zodiac->image)
                            <img src="{{ asset('storage/' . Auth::user()->zodiac->image) }}" alt="{{ Auth::user()->zodiac->name }}" class="img-fluid" style="max-width: 200px;">
                        @endif
                    </div>
                </div>
                <a href="{{ route('zodiac.all') }}" class="btn btn-info mt-3">View All Zodiacs</a>
            </div>
        </div>
    </div>
</div>
@else
{{-- <div class="row">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3>Don't know your zodiac sign?</h3>
                <p>Click the button below to find out!</p>
                <a href="{{ route('zodiac.index') }}" class="btn btn-light btn-lg">Check My Zodiac Now</a>
            </div>
        </div>
    </div>
</div> --}}
@endif
@endsection

@section('scripts')
<script>
    // Initialize Feather Icons
    feather.replace();
</script>
@endsection
