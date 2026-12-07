@extends('layouts.default')

@section('title', 'MindFit - Kesehatan & Keseimbangan Diri')

@section('content')

<main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container">
  <div class="row align-items-center">
    <div class="col-lg-6">
      <div class="hero-content">
        <h1>Pahami Pikiranmu <span>Rawat Tubuhmu</span></h1>
        <p>Mind Fit membantumu mengenali diri dan menjaga keseimbangan antara pikiran serta tubuh untuk hidup lebih baik.</p>
        <div class="hero-actions justify-content-center justify-content-lg-start">
          <a href="#pricing" class="btn-primary scrollto">Mulai Berlangganan</a>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="hero-image">
        <img src="assets/img/illustration/illustration-28.png" class="img-fluid floating" alt="">
      </div>
    </div>
  </div>
</div>


    </section><!-- /Hero Section -->

    <!-- About Section -->
   <section id="about" class="about section py-5">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Image Column -->
      <div class="col-lg-6">
        <div class="about-image text-center">
          <img src="{{ asset('assets/img/illustration/illustration-77.png') }}"
               alt="Tentang MindFit"
               class="img-fluid rounded-4 shadow-sm"
               style="max-height: 420px; object-fit: contain;">
        </div>
      </div>

      <!-- Content Column -->
      <div class="col-lg-6 d-flex align-items-center">
        <div class="content ps-lg-4">
          <h2 class="fw-bold mb-3">Mengenal Diri dan Menjaga Kesehatan dengan <span class="text-primary">MindFit</span></h2>
          <p class="lead text-muted mb-3">
            Website ini dibuat untuk mengajak masyarakat, terutama anak muda, mulai menerapkan pola hidup sehat dan lebih mengenal diri sendiri.
          </p>

          <p class="text-muted mb-4">
            Banyak anak muda yang masih bingung memahami diri, sering mengonsumsi makanan instan, dan tertarik pada hal-hal seperti zodiak.
            Melalui website ini, kami menghadirkan fitur seperti tes MBTI, perhitungan berat dan tinggi badan ideal, tes zodiak, serta prediksi siklus haid.
            Dengan fitur-fitur ini, kami berharap pengguna dapat mengenal kepribadian dan kondisi tubuh mereka dengan cara yang menarik, menyenangkan, dan bermanfaat.
          </p>

          <!-- Stats Row -->
          <div class="row text-center g-3">
            <div class="col-4">
              <h3 class="fw-bold mb-0">
                <span data-purecounter-start="0" data-purecounter-end="4" data-purecounter-duration="1" class="purecounter"></span>+
              </h3>
              <p class="small text-muted mb-0">Health Tools</p>
            </div>
            <div class="col-4">
              <h3 class="fw-bold mb-0">
                <span data-purecounter-start="0" data-purecounter-end="100" data-purecounter-duration="1" class="purecounter"></span>%
              </h3>
              <p class="small text-muted mb-0">Focus on Well-being</p>
            </div>
            <div class="col-4">
              <h3 class="fw-bold mb-0">
                <span data-purecounter-start="0" data-purecounter-end="1000" data-purecounter-duration="1" class="purecounter"></span>+
              </h3>
              <p class="small text-muted mb-0">Users Inspired</p>
            </div>
          </div>
          <!-- End Stats Row -->
        </div>
      </div>

    </div>
  </div>
</section>





    <!-- Features Section -->
    <<section id="services" class="features section py-5">

  <!-- Section Title -->
  <div class="container section-title text-center mb-5">
    <h2 class="fw-bold">Fitur MindFit</h2>
    <p class="text-muted">Temukan berbagai fitur menarik untuk memahami diri dan menjaga kesehatanmu dengan cara yang seru dan mudah.</p>
  </div>

  <div class="container">
    <div class="row gy-5">

      <!-- MBTI Test -->
      <div class="col-md-6 col-lg-6">
        <div class="features-card text-center p-4 shadow-sm rounded-4 h-100">
          <div class="icon-wrapper mb-3 text-primary">
            <i class="bi bi-person-bounding-box fs-1"></i>
          </div>
          <h3 class="fw-semibold">Tes Kepribadian MBTI</h3>
          <p class="text-muted">
            Kenali kepribadianmu lebih dalam dengan tes MBTI kami. Temukan tipe kepribadian dan cara terbaik memahami dirimu.
          </p>
          <div class="image-container mt-3">
            <img src="{{ asset('assets/img/illustration/illustration-14.png') }}" alt="Tes MBTI" class="img-fluid rounded-3">
          </div>
        </div>
      </div>

      <!-- Ideal Body Calculator -->
      <div class="col-md-6 col-lg-6">
        <div class="features-card text-center p-4 shadow-sm rounded-4 h-100">
          <div class="icon-wrapper mb-3 text-success">
            <i class="bi bi-heart-pulse fs-1"></i>
          </div>
          <h3 class="fw-semibold">Berat & Tinggi Ideal</h3>
          <p class="text-muted">
            Hitung berat dan tinggi badan idealmu untuk menjaga keseimbangan tubuh dan pola hidup yang lebih sehat.
          </p>
          <div class="image-container mt-3">
            <img src="{{ asset('assets/img/illustration/illustration-6.png') }}" alt="Badan Ideal" class="img-fluid rounded-3">
          </div>
        </div>
      </div>

      <!-- Menstrual Prediction -->
      <div class="col-md-6 col-lg-6">
        <div class="features-card text-center p-4 shadow-sm rounded-4 h-100">
          <div class="icon-wrapper mb-3 text-danger">
            <i class="bi bi-calendar-heart fs-1"></i>
          </div>
          <h3 class="fw-semibold">Prediksi Menstruasi</h3>
          <p class="text-muted">
            Catat dan prediksi siklus menstruasimu dengan mudah. Dapatkan pengingat dan tips menjaga kesehatan reproduksi.
          </p>
          <div class="image-container mt-3">
            <img src="{{ asset('assets/img/illustration/illustration-7.png') }}" alt="Prediksi Haid" class="img-fluid rounded-3">
          </div>
        </div>
      </div>

      <!-- Zodiac Feature -->
      <div class="col-md-6 col-lg-6">
        <div class="features-card text-center p-4 shadow-sm rounded-4 h-100">
          <div class="icon-wrapper mb-3 text-warning">
            <i class="bi bi-stars fs-1"></i>
          </div>
          <h3 class="fw-semibold">Zodiak & Kepribadian</h3>
          <p class="text-muted">
            Temukan karakter unikmu berdasarkan zodiak dan pelajari bagaimana pengaruhnya terhadap hubungan dan kesehatanmu.
          </p>
          <div class="image-container mt-3">
            <img src="{{ asset('assets/img/illustration/illustration-8.png') }}" alt="Zodiak" class="img-fluid rounded-3">
          </div>
        </div>
      </div>

    </div>
  </div>

</section>
<!-- /Features Section -->


    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title">
        <h2>Testimoni Pengguna</h2>
        <p>Dengar pengalaman pengguna MindFit yang telah merasakan manfaat dari fitur-fitur kami</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="testimonial-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 4000
              },
              "slidesPerView": 1,
              "spaceBetween": 30,
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              },
              "breakpoints": {
                "768": {
                  "slidesPerView": 2
                },
                "1200": {
                  "slidesPerView": 3
                }
              }
            }
          </script>

          <div class="swiper-wrapper">

            @forelse($testimonials as $testimonial)
            <!-- Testimonial Slide -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="testimonial-header">
                  @if($testimonial->image)
                    <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="img-fluid" loading="lazy">
                  @else
                    <div class="mx-auto" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: bold;">
                      {{ substr($testimonial->name, 0, 1) }}
                    </div>
                  @endif
                  <div class="rating">
                    @for($i = 1; $i <= 5; $i++)
                      @if($i <= $testimonial->rating)
                        <i class="bi bi-star-fill"></i>
                      @else
                        <i class="bi bi-star"></i>
                      @endif
                    @endfor
                  </div>
                </div>
                <div class="testimonial-body">
                  <p>{{ Str::limit($testimonial->message, 200, '...') }}</p>
                </div>
                <div class="testimonial-footer">
                  <h5>{{ $testimonial->name }}</h5>
                  <span>{{ $testimonial->title ?? 'User MindFit' }}</span>
                  <div class="quote-icon">
                    <i class="bi bi-chat-quote-fill"></i>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Slide -->
            @empty
            <!-- Default Testimonial if no approved testimonials -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="testimonial-header">
                  <img src="assets/img/person/person-f-12.webp" alt="Client" class="img-fluid" loading="lazy">
                  <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                </div>
                <div class="testimonial-body">
                  <p>MindFit sangat membantu saya memahami diri sendiri dan menjaga kesehatan dengan cara yang menyenangkan. Fitur-fiturnya lengkap dan mudah digunakan!</p>
                </div>
                <div class="testimonial-footer">
                  <h5>User MindFit</h5>
                  <span>Pengguna Premium</span>
                  <div class="quote-icon">
                    <i class="bi bi-chat-quote-fill"></i>
                  </div>
                </div>
              </div>
            </div>
            @endforelse

          </div>

          <div class="swiper-navigation">
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>

        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Pricing Section -->
   <section id="pricing" class="pricing section">

  <!-- Section Title -->
  <div class="container section-title">
    <h2>Paket Layanan</h2>
    <p>Pilih paket yang sesuai dengan kebutuhanmu untuk menjaga keseimbangan pikiran dan tubuh.</p>
  </div>
  <!-- End Section Title -->

  <div class="container">
    <div class="row justify-content-center g-4">

      <!-- Free Plan -->
      <div class="col-lg-4 col-md-6">
        <div class="pricing-card starter">
          <div class="plan-header">
            <h3 class="plan-name">Gratis</h3>
            <p class="plan-description">Dapatkan 3 token gratis untuk mencoba fitur premium.</p>
          </div>
          <div class="pricing-display">
            <div class="price">
              <span class="amount" style="font-size: 3rem;">3</span>
              <span class="period">Token Gratis</span>
            </div>
          </div>
          <div class="features-list">
            <div class="feature"><i class="bi bi-check2"></i> 3 Token untuk Fitur Premium</div>
            <div class="feature"><i class="bi bi-check2"></i> Tes MBTI</div>
            <div class="feature"><i class="bi bi-check2"></i> Tes Body Fat</div>
            <div class="feature"><i class="bi bi-check2"></i> Tracking Period</div>
            <div class="feature"><i class="bi bi-check2"></i> Hitung BMI</div>
          </div>
          <a href="{{ route('login') }}" class="btn-plan">Mulai Sekarang</a>
        </div>
      </div>
      <!-- End Free Plan -->

      <!-- Premium Plan -->
      <div class="col-lg-4 col-md-6">
        <div class="pricing-card professional featured">
          <div class="plan-header">
            <div class="featured-badge">Paling Populer</div>
            <h3 class="plan-name">Paket Token</h3>
            <p class="plan-description">Akses penuh ke semua fitur dengan 100 token untuk pengalaman maksimal.</p>
          </div>
          <div class="pricing-display">
            <div class="price">
              <span class="currency">Rp</span>
              <span class="amount">9.000</span>
            </div>
            <div class="mt-2">
              <span class="badge bg-success" style="font-size: 1rem; padding: 0.5rem 1rem;">100 Token</span>
            </div>
          </div>
          <div class="features-list">
            <div class="feature"><i class="bi bi-check2"></i> 100 Token untuk Semua Fitur</div>
            <div class="feature"><i class="bi bi-check2"></i> Tes MBTI</div>
            <div class="feature"><i class="bi bi-check2"></i> Body Fat Test</div>
            <div class="feature"><i class="bi bi-check2"></i> Prediksi Siklus Haid</div>
            <div class="feature"><i class="bi bi-check2"></i> Riwayat & Statistik Lengkap</div>
            <div class="feature"><i class="bi bi-check2"></i> Token Tidak Kadaluarsa</div>
          </div>
          <a href="{{ route('login') }}" class="btn-plan">Beli Sekarang</a>
        </div>
      </div>
      <!-- End Premium Plan -->

    </div>

    <div class="row justify-content-center mt-5">
      <div class="col-lg-8 text-center">
        <div class="pricing-footer">
          <p class="guarantee-text">Pembayaran satu kali • Token tidak kadaluarsa • Tanpa biaya tersembunyi</p>
          <p class="contact-text">Butuh bantuan? <a href="/#contact">Hubungi tim kami</a></p>
        </div>
      </div>
    </div>

  </div>

</section>



    <!-- Faq Section -->
    <section id="faq" class="faq section">

  <!-- Section Title -->
  <div class="container section-title">
    <h2>Pertanyaan yang Sering Diajukan</h2>
    <p>Beberapa pertanyaan umum seputar penggunaan dan fitur MindFit.</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">

        <div class="faq-wrapper">

          <!-- FAQ 1 -->
          <div class="faq-item faq-active">
            <div class="faq-header">
              <span class="faq-number">01</span>
              <h4>Apa itu MindFit?</h4>
              <div class="faq-toggle">
                <i class="bi bi-plus"></i>
                <i class="bi bi-dash"></i>
              </div>
            </div>
            <div class="faq-content">
              <div class="content-inner">
                <p>
                  MindFit adalah website kesehatan yang membantu kamu mengenali diri sendiri dan menjaga keseimbangan hidup melalui fitur seperti tes MBTI, perhitungan berat & tinggi badan ideal, tes zodiak, dan prediksi siklus haid.
                </p>
              </div>
            </div>
          </div><!-- End FAQ Item -->

          <!-- FAQ 2 -->
          <div class="faq-item">
            <div class="faq-header">
              <span class="faq-number">02</span>
              <h4>Bagaimana sistem token di MindFit bekerja?</h4>
              <div class="faq-toggle">
                <i class="bi bi-plus"></i>
                <i class="bi bi-dash"></i>
              </div>
            </div>
            <div class="faq-content">
              <div class="content-inner">
                <p>
                  Setiap pengguna baru mendapat <strong>3 token gratis</strong> saat mendaftar. Token digunakan untuk mengakses fitur seperti MBTI Test dan Body Fat Test. Jika token habis, kamu bisa membeli paket <strong>100 token</strong> untuk akses penuh ke semua fitur premium.
                </p>
              </div>
            </div>
          </div><!-- End FAQ Item -->

          <!-- FAQ 3 -->
          <div class="faq-item">
            <div class="faq-header">
              <span class="faq-number">03</span>
              <h4>Bagaimana cara menghitung berat dan tinggi badan ideal?</h4>
              <div class="faq-toggle">
                <i class="bi bi-plus"></i>
                <i class="bi bi-dash"></i>
              </div>
            </div>
            <div class="faq-content">
              <div class="content-inner">
                <p>
                  Cukup masukkan tinggi dan berat badanmu pada fitur <em>Berat & Tinggi Badan Ideal</em>, lalu sistem akan otomatis menghitung menggunakan rumus BMI (Body Mass Index) untuk memberikan hasil yang akurat.
                </p>
              </div>
            </div>
          </div><!-- End FAQ Item -->

          <!-- FAQ 4 -->
          <div class="faq-item">
            <div class="faq-header">
              <span class="faq-number">04</span>
              <h4>Apakah data pribadi saya aman di MindFit?</h4>
              <div class="faq-toggle">
                <i class="bi bi-plus"></i>
                <i class="bi bi-dash"></i>
              </div>
            </div>
            <div class="faq-content">
              <div class="content-inner">
                <p>
                  Ya! MindFit menjaga privasi pengguna dengan serius. Semua data yang kamu masukkan hanya digunakan untuk perhitungan di dalam website dan tidak dibagikan ke pihak mana pun.
                </p>
              </div>
            </div>
          </div><!-- End FAQ Item -->

          <!-- FAQ 5 -->
          <div class="faq-item">
            <div class="faq-header">
              <span class="faq-number">05</span>
              <h4>Bagaimana cara memulai menggunakan MindFit?</h4>
              <div class="faq-toggle">
                <i class="bi bi-plus"></i>
                <i class="bi bi-dash"></i>
              </div>
            </div>
            <div class="faq-content">
              <div class="content-inner">
                <p>
                  Kamu bisa langsung klik tombol <strong>“Start Journey”</strong> di halaman utama untuk mulai mencoba fitur-fitur MindFit tanpa harus login. Jika ingin menyimpan hasil tes, cukup daftar akun gratis.
                </p>
              </div>
            </div>
          </div><!-- End FAQ Item -->

        </div><!-- End FAQ Wrapper -->
      </div>
    </div>
  </div>

</section>
<!-- /Faq Section -->

    <!-- Contact Section -->
   <section id="contact" class="contact section">

  <!-- Section Title -->
  <div class="container section-title">
    <h2>Kontak Kami</h2>
    <p>Punya pertanyaan atau saran? Kami senang mendengarnya! Hubungi tim MindFit untuk bantuan atau kerja sama.</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row align-items-stretch">

      <!-- Contact Form -->
      <div class="col-lg-7 order-lg-1 order-2">
        <div class="contact-form-container">
          <div class="form-intro">
            <h2>Kirim Pesan</h2>
            <p>
              Isi formulir di bawah ini untuk menghubungi tim MindFit. Kami akan membalas!
            </p>
          </div>

          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form action="{{ route('contact.store') }}" method="POST" class="contact-form" id="contactForm">
            @csrf
            <div class="row">
              <div class="col-md-6">
                <div class="form-field">
                  <input type="text" name="name" class="form-input" id="userName" placeholder="Nama Anda" required>
                  <label for="userName" class="field-label">Nama</label>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-field">
                  <input type="email" name="email" class="form-input" id="userEmail" placeholder="Email Anda" required>
                  <label for="userEmail" class="field-label">Email</label>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-field">
                  <input type="tel" name="phone" class="form-input" id="userPhone" placeholder="Nomor Telepon">
                  <label for="userPhone" class="field-label">Telepon</label>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-field">
                  <input type="text" name="subject" class="form-input" id="messageSubject" placeholder="Subjek Pesan" required>
                  <label for="messageSubject" class="field-label">Subjek</label>
                </div>
              </div>
            </div>

            <div class="form-field message-field">
              <textarea name="message" class="form-input message-input" id="userMessage" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>
              <label for="userMessage" class="field-label">Pesan</label>
            </div>

            <button type="submit" class="send-button" id="submitBtn">
              Kirim Pesan
              <span class="button-arrow">→</span>
            </button>
          </form>
        </div>
      </div>

      <!-- Contact Info Sidebar -->
      <div class="col-lg-5 order-lg-2 order-1">
        <div class="contact-sidebar">
          <div class="contact-header">
            <h3>Hubungi Kami</h3>
            <p>
              Tim MindFit selalu terbuka untuk saran, kerja sama, atau pertanyaan seputar fitur kami.
            </p>
          </div>

          <div class="contact-methods">
            <div class="contact-method">
              <div class="contact-icon">
                <i class="bi bi-geo-alt"></i>
              </div>
              <div class="contact-details">
                <span class="method-label">Alamat</span>
                <p>Universitas Teknologi Digital, Kota Bandung, Indonesia</p>
              </div>
            </div>

            <div class="contact-method">
              <div class="contact-icon">
                <i class="bi bi-envelope"></i>
              </div>
              <div class="contact-details">
                <span class="method-label">Email</span>
                <p>mindfit.dev@gmail.com</p>
              </div>
            </div>

        </div>
      </div><!-- End Sidebar -->

    </div>
  </div>
</section>
<!-- /Contact Section -->

  </main>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto scroll to contact section if there's a session message
    @if(session('success') || session('error') || $errors->any())
        setTimeout(function() {
            var contactSection = document.getElementById('contact');
            if (contactSection) {
                contactSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 300);
    @endif

    // Form submission handler
    $('#contactForm').on('submit', function() {
        var btn = $('#submitBtn');
        btn.prop('disabled', true);
        btn.html('<i class="bi bi-hourglass-split"></i> Mengirim... <span class="button-arrow">→</span>');
    });
});
</script>
@endpush
