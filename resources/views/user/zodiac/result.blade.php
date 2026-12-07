@extends('user.layout.default')

@section('title', 'Hasil Zodiac - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Success Message -->
        <div class="alert alert-success" style="border-radius: 15px; border: none; box-shadow: 0 3px 10px rgba(16, 185, 129, 0.2);">
            <div class="d-flex align-items-center">
                <i data-feather="gift" style="width: 24px; height: 24px; margin-right: 15px;"></i>
                <div>
                    <strong>Berhasil!</strong> Zodiak Anda berhasil ditemukan. Cek Zodiak 100% GRATIS!
                </div>
            </div>
        </div>

        <!-- Result Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header text-center" style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 40px; border: none;">
                <div style="font-size: 80px; margin-bottom: 20px;">{{ $zodiac->symbol }}</div>
                <h2 class="mb-2 text-white">{{ $zodiac->name }}</h2>
                <p class="text-white mb-0">
                    {{ \Carbon\Carbon::create()->locale('id')->month($zodiac->start_month)->translatedformat('F') }} {{ $zodiac->start_day }} -
                    {{ \Carbon\Carbon::create()->locale('id')->month($zodiac->end_month)->translatedformat('F') }} {{ $zodiac->end_day }}
                </p>
            </div>
            <div class="card-body" style="padding: 30px;">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h5><i data-feather="box"></i> Elemen</h5>
                        <p class="lead">{{ $zodiac->element }}</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h5><i data-feather="award"></i> Angka Keberuntungan</h5>
                        <p class="lead">{{ $zodiac->lucky_number }}</p>
                    </div>
                    <div class="col-12 mb-4">
                        <h5><i data-feather="info"></i> Deskripsi</h5>
                        <p>{{ $zodiac->description }}</p>
                    </div>
                    <div class="col-12 mb-4">
                        <h5><i data-feather="star"></i> Karakteristik</h5>
                        <p>{{ $zodiac->characteristics }}</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h5><i data-feather="thumbs-up"></i> Kelebihan</h5>
                        <p>{{ $zodiac->strengths }}</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h5><i data-feather="thumbs-down"></i> Kelemahan</h5>
                        <p>{{ $zodiac->weaknesses }}</p>
                    </div>
                    <div class="col-12 mb-4">
                        <h5><i data-feather="droplet"></i> Warna Keberuntungan</h5>
                        <p><strong>{{ $zodiac->lucky_color }}</strong></p>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('user.zodiac.index') }}" class="btn btn-primary" style="background: #6fa8ff; color:#ffffff">
                        <i data-feather="arrow-left"></i> Cek Lagi
                    </a>
                    <a href="{{ route('user.history.index') }}" class="btn btn-secondary" style="background: #6fa8ff; color:#ffffff">
                        <i data-feather="clock"></i> Lihat Riwayat
                    </a>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-light" style="background: #6fa8ff; color:#ffffff">
                        <i data-feather="home"></i> Dasbor
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();
</script>

<style>
/* Hover effects for buttons */
.btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    transition: all 0.3s ease;
}
.btn:hover {
    background: linear-gradient(135deg, #5568d3, #6a3f91);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    transform: translateY(-2px);
}
</style>
@endsection
