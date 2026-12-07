<div class="page-header">
    <nav class="navbar navbar-expand-lg d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center" style="gap: 10px;">
            <div id="navbarNav">
                <ul class="navbar-nav" id="leftNav">
                    <li class="nav-item nav-toggle-item">
                        <a class="nav-link" id="sidebar-toggle" href="#"><i data-feather="arrow-left"></i></a>
                    </li>
                </ul>
            </div>
            <div class="d-flex align-items-center logo">
                <a href="{{ route('user.dashboard') }}" class="d-block text-logo">
                    <img src="{{ asset('assets/img/logo.png') }}" style="height: 80%">
                </a>
            </div>
        </div>
        <div id="headerNav">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link profile-dropdown" href="#" id="profileDropDown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if(Auth::user()->image)
                            <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="{{ Auth::user()->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        @else
                            <img src="{{ asset('assets/dash/images/avatars/profile-image.png') }}" alt="{{ Auth::user()->name }}">
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end profile-drop-menu" aria-labelledby="profileDropDown">
                        <a class="dropdown-item" href="{{ route('user.profile') }}"><i data-feather="user"></i>Profile</a>
                        <a class="dropdown-item" href="{{ route('user.token.index') }}">
                            <i data-feather="credit-card"></i>Tokens
                            <span class="badge rounded-pill bg-success">{{ Auth::user()->free_tokens ?? 0 }}</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#" id="logout-link">
                            <i data-feather="log-out"></i>Logout
                        </a>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</div>

