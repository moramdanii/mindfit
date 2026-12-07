<footer id="footer" class="footer position-relative light-background">

  <div class="container">
    <div class="row gy-5">

      <div class="col-lg-4">
        <div class="footer-content">
          <a href="" class="logo d-flex align-items-center mb-4">
            <span class="sitename">MindFit</span>
          </a>
          <p class="mb-4">
            MindFit adalah platform all-in-one untuk membantu Anda memahami diri lebih baik melalui berbagai tes kepribadian dan kesehatan. Kami menyediakan layanan MBTI, zodiak, BMI, dan prediksi haid.
          </p>

        </div>
      </div>

      <div class="col-lg-2 col-6">
        <div class="footer-links">
          <h4>Perusahaan</h4>
          <ul>
            <li><a href="{{ route('about') }}"><i class="bi bi-chevron-right"></i> Tentang Kami</a></li>

            <li><a href="{{ url('/#contact') }}"><i class="bi bi-chevron-right"></i> Kontak</a></li>
            <li><a href="{{ route('terms') }}"><i class="bi bi-chevron-right"></i> Syarat & Ketentuan</a></li>
            <li><a href="{{ route('privacy') }}"><i class="bi bi-chevron-right"></i> Kebijakan Privasi</a></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-2 col-6">
        <div class="footer-links">
          <h4>Fitur Kami</h4>
          <ul>
            <li><a href="{{ url('/') }}" data-section="mbti"><i class="bi bi-chevron-right"></i> Tes MBTI</a></li>
            <li><a href="{{ url('/') }}" data-section="ideal"><i class="bi bi-chevron-right"></i> BMI & Berat Ideal</a></li>
            <li><a href="{{ url('/') }}" data-section="haid"><i class="bi bi-chevron-right"></i> Prediksi Haid</a></li>
            <li><a href="{{ route('zodiac.index') }}"><i class="bi bi-chevron-right"></i> Zodiak</a></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="footer-contact">
          <h4>Hubungi Kami</h4>
          <div class="contact-item">
            <div class="contact-icon">
              <i class="bi bi-geo-alt"></i>
            </div>
            <div class="contact-info">
              <p>Universitas Teknologi Digital<br>Kota Bandung<br>Indonesia</p>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon">
              <i class="bi bi-envelope"></i>
            </div>
            <div class="contact-info">
              <p>mindfit.dev@gmail.com</p>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>

  <div class="footer-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="copyright">
            <p>© <span>Copyright</span> <a href="https://github.com/Denngrh"> <strong class="px-1 sitename">MyWebsite</strong></a> <span>All Rights Reserved</span></p>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="footer-bottom-links">
            <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
            <a href="{{ route('terms') }}">Syarat & Ketentuan</a>
          </div>
          <div class="credits">
            Designed by
            <a href="https://github.com/Denngrh">Baden Nugraha</a>
            <br>
            <a href="https://github.com/Denngrh">M Fajar Maulana</a>
            <br>
            <a href="https://github.com/Denngrh">Moh Ramdani</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
  <i class="bi bi-arrow-up-short"></i>
</a>

<!-- Preloader -->
<div id="preloader"></div>
