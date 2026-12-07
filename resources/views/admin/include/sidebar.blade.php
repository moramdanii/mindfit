<div class="page-sidebar">
    <ul class="list-unstyled accordion-menu">
        <li class="sidebar-title">
            Main
        </li>
        <li class="{{ Request::is('admin/dashboard*') || Request::is('admin') ? 'active-page' : '' }}">
            <a href="{{ route('admin.dashboard') }}"><i data-feather="home"></i>Dashboard</a>
        </li>
        <li class="sidebar-title">
            Management
        </li>
        <li class="{{ Request::is('admin/user*') ? 'active-page' : '' }}">
            <a href="{{ route('admin.user.index') }}"><i data-feather="users"></i>Users</a>
        </li>
        <li class="{{ Request::is('admin/zodiac*') ? 'active-page' : '' }}">
            <a href="{{ route('admin.zodiac.index') }}"><i data-feather="star"></i>Zodiac</a>
        </li>
        <li class="{{ Request::is('admin/bodyfat-category*') || Request::is('admin/bodyfat-results*') ? 'active-page' : '' }}">
            <a href="#"><i data-feather="activity"></i>Body Fat<i class="fas fa-chevron-right dropdown-icon"></i></a>
            <ul class="">
                <li class="{{ Request::is('admin/bodyfat-category*') ? 'active-page' : '' }}">
                    <a href="{{ route('admin.bodyfat-category.index') }}"><i class="far fa-circle"></i>Categories</a>
                </li>
                <li class="{{ Request::is('admin/bodyfat-results*') ? 'active-page' : '' }}">
                    <a href="{{ route('admin.bodyfat-results.index') }}"><i class="far fa-circle"></i>Test Results</a>
                </li>
            </ul>
        </li>
        <li class="{{ Request::is('admin/mbti*') ? 'active-page' : '' }}">
            <a href="#"><i data-feather="zap"></i>MBTI<i class="fas fa-chevron-right dropdown-icon"></i></a>
            <ul class="">
            <li class="{{ Request::is('admin/mbti-types*') ? 'active-page' : '' }}">
                <a href="{{ route('admin.mbti-types.index') }}"><i class="far fa-circle"></i>MBTI Types</a>
            </li>
            <li class="{{ Request::is('admin/mbti-questions*') ? 'active-page' : '' }}">
                <a href="{{ route('admin.mbti-questions.index') }}"><i class="far fa-circle"></i>Question</a>
            </li>
            <li class="{{ Request::is('admin/mbti-results*') ? 'active-page' : '' }}">
                <a href="{{ route('admin.mbti.results') }}"><i class="far fa-circle"></i>Test Results</a>
            </li>
            </ul>
        </li>
        <li class="{{ Request::is('admin/period*') ? 'active-page' : '' }}">
            <a href="#"><i data-feather="calendar"></i>Period Tracker<i class="fas fa-chevron-right dropdown-icon"></i></a>
            <ul class="">
            <li class="{{ Request::is('admin/period') && !Request::is('admin/period/tips*') ? 'active-page' : '' }}">
                <a href="{{ route('admin.period.index') }}"><i class="far fa-circle"></i>Statistics</a>
            </li>
            <li class="{{ Request::is('admin/period/tips*') ? 'active-page' : '' }}">
                <a href="{{ route('admin.period.tips.index') }}"><i class="far fa-circle"></i>Health Tips</a>
            </li>
            </ul>
        </li>
        <li class="{{ Request::is('admin/testimonial*') ? 'active-page' : '' }}">
            <a href="{{ route('admin.testimonial.index') }}"><i data-feather="message-circle"></i>Testimonials</a>
        </li>
        <li class="sidebar-title">
            Settings
        </li>
        <li class="{{ Request::is('admin/profile*') ? 'active-page' : '' }}">
            <a href="{{ route('admin.profile') }}"><i data-feather="user"></i>Profil</a>
        </li>
        <li class="{{ Request::is('admin/contact*') ? 'active-page' : '' }}">
            <a href="{{ route('admin.contact.index') }}">
                <i data-feather="inbox"></i>Pesan Kontak
                @php
                    $unreadCount = \App\Models\Contact::where('status', 'unread')->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="badge bg-danger rounded-pill ms-2">{{ $unreadCount }}</span>
                @endif
            </a>
        </li>
        <li class="{{ Request::is('admin/smtp-settings*') ? 'active-page' : '' }}">
            <a href="{{ route('admin.smtp.settings') }}"><i data-feather="mail"></i>SMTP Settings</a>
        </li>
    </ul>
</div>
