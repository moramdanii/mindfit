@extends('user.layout.default')

@section('title', 'Semua Zodiac - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: #6fa8ff">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white"><i data-feather="star"></i> Semua Zodiac</h4>
                    <a href="{{ route('user.zodiac.index') }}" class="btn btn-light btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body" style="padding: 30px;">
                <div class="alert alert-info" style="border-radius: 10px;">
                    <i data-feather="info"></i> Informasi zodiac gratis, tidak memerlukan token!
                </div>

                <div class="row">
                    @foreach($zodiacs as $zodiac)
                    <div class="col-md-4 col-lg-3 mb-4">
                        <div class="card h-100" style="border: 2px solid #e5e7eb; border-radius: 15px; transition: all 0.3s;"
                             onmouseover="this.style.borderColor='#667eea'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(102, 126, 234, 0.3)'"
                             onmouseout="this.style.borderColor='#e5e7eb'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div class="card-body text-center" style="padding: 25px;">
                                <div style="font-size: 48px; margin-bottom: 15px;">{{ $zodiac->symbol }}</div>
                                <h5 class="mb-2"><strong>{{ $zodiac->name }}</strong></h5>
                                <p class="text-muted mb-2" style="font-size: 13px;">
                                    {{ \Carbon\Carbon::create()->month($zodiac->start_month)->format('M') }} {{ $zodiac->start_day }} -
                                    {{ \Carbon\Carbon::create()->month($zodiac->end_month)->format('M') }} {{ $zodiac->end_day }}
                                </p>
                                <span class="badge" style="background: #667eea; color: white;">{{ $zodiac->element }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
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
@endsection
