<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

    <a href="{{ url('/') }}" class="logo d-flex align-items-center ps-0 ms-0">
      <img src="{{ asset('assets/img/logo.png') }}" alt="MindFit Logo" style="height: 50px;">
    </a>



      <nav id="navmenu" class="navmenu">
        <ul>
  <li><a href="{{ url('/') }}#hero" class="active">Beranda</a></li>
  <li><a href="{{ url('/') }}#about">Tentang</a></li>
  <li class="dropdown">
    <a href="#"><span>Fitur Kami</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
    <ul>
      @auth
        {{-- Logged in users - redirect based on role --}}
        @if(Auth::user()->role === 'admin')
          <li><a href="{{ route('admin.zodiac.index') }}"><i class="bi bi-star me-2"></i>Zodiak & Kepribadian</a></li>
          <li><a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</a></li>
        @else
          <li><a href="{{ route('user.zodiac.index') }}"><i class="bi bi-star me-2"></i>Zodiak & Kepribadian</a></li>
          <li><a href="#"><i class="bi bi-people me-2"></i>Tes MBTI</a></li>
          <li><a href="#"><i class="bi bi-calculator me-2"></i>BMI & Berat Ideal</a></li>
          <li><a href="#"><i class="bi bi-calendar-heart me-2"></i>Prediksi Haid</a></li>
        @endif
      @else
        {{-- Guest users - show coming soon or public info --}}
        <li><a href="{{ url('/') }}#mbti"><i class="bi bi-people me-2"></i>Tes MBTI</a></li>
        <li><a href="{{ url('/') }}#ideal"><i class="bi bi-calculator me-2"></i>Berat & Tinggi Badan Ideal</a></li>
        <li><a href="{{ url('/') }}#haid"><i class="bi bi-calendar-heart me-2"></i>Prediksi Haid</a></li>
        <li><a href="{{ route('zodiac.index') }}"><i class="bi bi-star me-2"></i>Zodiak & Kepribadian</a></li>
      @endauth
    </ul>
  </li>
  <li><a href="{{ url('/') }}#pricing">Paket Layanan</a></li>
  <li><a href="{{ url('/') }}#contact">Kontak</a></li>

  @auth
  <li class="dropdown ms-2">
    <a href="#" class="btn btn-primary rounded-pill px-3 py-2 d-inline-flex align-items-center dropdown-toggle"
       style="background: rgb(225, 235, 255);transition: all 0.3s ease;">
      <i class="bi bi-person-circle me-2"></i>
      <span>{{ Auth::user()->name }}</span>
    </a>
    <ul style="min-width: 250px;">
      <!-- Token Info Card -->
      <li class="px-3 py-3" style="background: #6fa8ff; color: white; border-radius: 8px 8px 0 0;">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <small style="opacity: 0.9;">Token Tersedia</small><br>
            <strong class="fs-4">
              <i class="bi bi-gem me-1"></i>{{ Auth::user()->free_tokens }}
            </strong>
          </div>
          <div style="font-size: 32px; opacity: 0.3;">
            <i class="bi bi-coin"></i>
          </div>
        </div>
      </li>

      <li><hr class="dropdown-divider my-0"></li>

      <!-- Menu Items -->
      @if(Auth::user()->role === 'admin')
        {{-- Admin Menu --}}
        <li>
          <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center py-2">
            <i class="bi bi-speedometer2 me-2 text-success"></i>
            <span>Admin Dashboard</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.user.index') }}" class="d-flex align-items-center py-2">
            <i class="bi bi-people me-2 text-primary"></i>
            <span>Kelola Pengguna</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.testimonial.index') }}" class="d-flex align-items-center py-2">
            <i class="bi bi-chat-quote me-2 text-info"></i>
            <span>Kelola Testimonial</span>
          </a>
        </li>
      @else
        {{-- User Menu --}}
        <li>
          <a href="{{ route('user.profile') }}" class="d-flex align-items-center py-2">
            <i class="bi bi-person me-2 text-primary"></i>
            <span>Profil Saya</span>
          </a>
        </li>
        <li>
          <a href="{{ route('user.history.index') }}" class="d-flex align-items-center py-2">
            <i class="bi bi-clock-history me-2 text-info"></i>
            <span>Riwayat Aktivitas</span>
          </a>
        </li>
        <li>
          <a href="{{ route('user.dashboard') }}" class="d-flex align-items-center py-2">
            <i class="bi bi-speedometer2 me-2 text-success"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="{{ url('/') }}#pricing" class="d-flex align-items-center py-2">
            <i class="bi bi-credit-card me-2 text-warning"></i>
            <span>Beli Token</span>
          </a>
        </li>
      @endif

      <li><hr class="dropdown-divider"></li>

      <!-- Logout -->
      <li>
        <form method="POST" action="{{ route('logout') }}" id="logout-form" class="d-inline w-100">
          @csrf
          <button type="button" onclick="confirmLogout()" class="dropdown-item text-danger d-flex align-items-center py-2"
                  style="background: none; border: none; width: 100%; text-align: left; transition: all 0.2s;">
            <i class="bi bi-box-arrow-right me-2"></i>
            <span>Logout</span>
          </button>
        </form>
      </li>
    </ul>
  </li>
  @else
  <li class="ms-2">
    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 d-inline-flex align-items-center"
       style="border: 2px solid #6fa8ff; transition: all 0.3s ease;">
      <i class="bi bi-person-plus me-2"></i>Login
    </a>
  </li>
  @endauth
</ul>


        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

<!-- Custom Styles for User Dropdown -->
<style>
  /* User Dropdown Button Hover */
  .navmenu .dropdown > a.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
  }

  /* Dropdown Menu Styling */
  .navmenu .dropdown ul {
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    border: none;
    overflow: hidden;
  }

  /* Dropdown Menu Items Hover */
  .navmenu .dropdown ul li a:hover,
  .navmenu .dropdown ul li button:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
    padding-left: 20px !important;
  }

  /* Logout Button Hover */
  .navmenu .dropdown ul li button.text-danger:hover {
    background-color: #fee;
    color: #dc3545 !important;
  }

  /* Icon Colors on Hover */
  .navmenu .dropdown ul li a:hover i.text-primary {
    color: #0d6efd !important;
  }
  .navmenu .dropdown ul li a:hover i.text-info {
    color: #0dcaf0 !important;
  }
  .navmenu .dropdown ul li a:hover i.text-success {
    color: #198754 !important;
  }
  .navmenu .dropdown ul li a:hover i.text-warning {
    color: #ffc107 !important;
  }

  /* Smooth Transitions */
  .navmenu .dropdown ul li a,
  .navmenu .dropdown ul li button {
    transition: all 0.3s ease;
    padding-left: 15px;
  }

  /* Feature Menu Icons */
  .navmenu .dropdown ul li a i {
    font-size: 14px;
    opacity: 0.8;
  }

  .navmenu .dropdown ul li a:hover i {
    opacity: 1;
  }

  /* Login button – biru muda */
.navmenu a.btn-outline-primary:hover,
.navmenu a.btn-outline-primary:focus,
.navmenu a.btn-outline-primary:active,
.navmenu a.btn-outline-primary:focus-visible {
  background-color: rgba(13, 110, 253, 0.15) !important;
  color: #0d6efd !important;
  box-shadow: none !important;
}

</style>

<!-- SweetAlert2 Library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Logout Confirmation Script -->
<script>
  function confirmLogout() {
    Swal.fire({
      title: 'Keluar dari Akun?',
      text: 'Anda yakin ingin keluar?',
      icon: 'question',
      iconColor: '#94a3b8',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#3b82f6',
      confirmButtonText: 'Ya, Keluar!',
      cancelButtonText: 'Batal',
      reverseButtons: true,
      customClass: {
        popup: 'border-0 shadow-lg',
        title: 'fw-bold fs-5',
        confirmButton: 'btn btn-danger px-4 py-2 fw-semibold',
        cancelButton: 'btn btn-primary px-4 py-2 fw-semibold'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        // Show loading
        Swal.fire({
          title: 'Logging out...',
          text: 'Mohon tunggu sebentar',
          allowOutsideClick: false,
          allowEscapeKey: false,
          showConfirmButton: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        // Submit logout form
        document.getElementById('logout-form').submit();
      }
    });
  }
</script>
