<div class="page-sidebar">
    <ul class="list-unstyled accordion-menu">
        <li class="sidebar-title">
            Utama
        </li>
        <li class="{{ Request::is('user/dashboard*') || Request::is('user') ? 'active-page' : '' }}">
            <a href="{{ route('user.dashboard') }}"><i data-feather="home"></i>Dashboard</a>
        </li>
        <li class="sidebar-title">
            Fitur
        </li>
        <li class="{{ Request::is('user/zodiac*') ? 'active-page' : '' }}">
            <a href="{{ route('user.zodiac.index') }}"><i data-feather="star"></i>Cek Zodiak</a>
        </li>
        <li class="{{ Request::is('user/bodyfat*') ? 'active-page' : '' }}">
            <a href="{{ route('user.bodyfat.index') }}"><i data-feather="activity"></i>Tes Lemak Tubuh</a>
        </li>

        @if(Auth::user()->gender === 'F')
        <li class="{{ Request::is('user/period*') ? 'active-page' : '' }}">
            <a href="#"><i data-feather="calendar"></i>Prediksi Haid<i class="fas fa-chevron-right dropdown-icon"></i></a>
            <ul class="">
                <li><a href="{{ route('user.period.index') }}"><i class="far fa-circle"></i>Dashboard</a></li>
                <li><a href="{{ route('user.period.calendar') }}"><i class="far fa-circle"></i>Kalender</a></li>
                <li><a href="{{ route('user.period.history') }}"><i class="far fa-circle"></i>Riwayat</a></li>
            </ul>
        </li>
        @endif

        <li class="{{ Request::is('user/mbti*') ? 'active-page' : '' }}">
            <a href="{{ route('user.mbti.index') }}"><i data-feather="zap"></i>Tes MBTI</a>
        </li>
        <li class="{{ Request::is('user/history*') ? 'active-page' : '' }}">
            <a href="{{ route('user.history.index') }}"><i data-feather="clock"></i>Riwayat</a>
        </li>

        <li class="sidebar-title">
            Akun
        </li>
        <li class="{{ Request::is('user/testimonial*') ? 'active-page' : '' }}">
            <a href="{{ route('user.testimonial.index') }}"><i data-feather="message-square"></i>Ulasan</a>
        </li>
        <li class="{{ Request::is('user/profile*') ? 'active-page' : '' }}">
            <a href="{{ route('user.profile') }}"><i data-feather="user"></i>Profil</a>
        </li>
        <li class="{{ Request::is('user/token*') ? 'active-page' : '' }}">
            <a href="{{ route('user.token.index') }}"><i data-feather="credit-card"></i>Token Saya<span class="badge rounded-pill bg-success ms-2">{{ Auth::user()->free_tokens ?? 0 }}</span></a>
        </li>
    </ul>
</div>
