@extends('layouts.app')

@section('content')

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url({{ asset('assets/img/navbar-bg.jpeg') }});">
  <div class="container position-relative">
    <h1>Detail Proyek</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li><a href="{{ url('/portfolio') }}">Portofolio</a></li>
        <li class="current">UI/UX Branding GoEdu</li>
      </ol>
    </nav>
  </div>
</div>
<!-- End Page Title -->

<!-- Project Details Section -->
<section id="project-details" class="project-details section py-5">

  <div class="container" data-aos="fade-up">

    <!-- Swiper Slider -->
    <div class="portfolio-details-slider swiper init-swiper mb-5">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": { "delay": 4000 },
          "slidesPerView": "auto",
          "navigation": {
            "nextEl": ".swiper-button-next",
            "prevEl": ".swiper-button-prev"
          },
          "pagination": {
            "el": ".swiper-pagination",
            "clickable": true
          }
        }
      </script>

      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/projects/porto2.png') }}" class="img-fluid rounded-3 shadow-sm" alt="UI/UX Branding GoEdu">
        </div>
      </div>

      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
      <div class="swiper-pagination"></div>
    </div>
    <!-- End Slider -->

    <div class="row justify-content-between gy-5">

      <!-- Deskripsi Project -->
      <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
        <div class="portfolio-description">
          <h2 class="fw-bold mb-3">UI/UX Branding GoEdu</h2>
          <p>
            <strong>GoEdu</strong> adalah platform edukasi digital yang berfokus pada pembelajaran interaktif untuk pelajar dan mahasiswa. 
            Tim <strong>Kreativa Digital Agency</strong> dipercaya untuk merancang identitas visual dan antarmuka pengguna (UI/UX) 
            agar platform ini tampil profesional dan mudah digunakan.
          </p>

          <p>
            Proses desain dimulai dengan riset pengguna dan analisis perilaku belajar daring. 
            Hasilnya adalah tampilan antarmuka yang bersih, warna-warna yang lembut, dan navigasi yang intuitif — 
            menciptakan pengalaman belajar yang menyenangkan serta efisien bagi pengguna.
          </p>

          <blockquote class="p-4 bg-light border-start border-4 border-primary rounded-3 mt-4">
            <i class="bi bi-quote quote-icon-left"></i>
            <span>“Tampilan baru GoEdu membuat pengguna lebih betah belajar dan meningkatkan engagement hingga 40%.”</span>
            <i class="bi bi-quote quote-icon-right"></i>
            <div class="mt-2 fw-semibold">— GoEdu Product Team</div>
          </blockquote>

          <p class="mt-4">
            Desain ini tidak hanya memperkuat citra brand, tetapi juga meningkatkan jumlah pendaftar baru 
            berkat pengalaman pengguna yang lebih baik di berbagai perangkat.
          </p>
        </div>
      </div>

      <!-- Info Project -->
      <div class="col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="portfolio-info bg-light p-4 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3">Informasi Proyek</h3>
          <ul class="list-unstyled">
            <li><strong>Kategori:</strong> UI/UX Design</li>
            <li><strong>Klien:</strong> GoEdu Indonesia</li>
            <li><strong>Tanggal:</strong> 18 Juni 2025</li>
            <li><strong>URL:</strong> <a href="https://goedu.id" target="_blank">goedu.id</a></li>
          </ul>
          
        </div>
      </div>

    </div>

  </div>

</section>
<!-- /Project Details Section -->

@endsection
