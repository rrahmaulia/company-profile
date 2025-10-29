@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url({{ asset('assets/img/navbar-bg.jpeg') }});">
  <div class="container position-relative">
    <h1>Layanan</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li class="current">Layanan</li>
      </ol>
    </nav>
  </div>
</div>
<!-- End Page Title -->

<!-- Services Section -->
<section id="services" class="services section light-background">

  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="service-item position-relative">
          <div class="icon">
            <i class="fa-solid fa-globe"></i>
          </div>
          <h3>Web & App Development</h3>
          <p>
            Kami merancang dan membangun website profesional yang responsif, cepat, dan menarik. 
            Dari landing page hingga sistem berbasis web, semuanya disesuaikan dengan kebutuhan dan identitas brand Anda.
          </p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="service-item position-relative">
          <div class="icon">
            <i class="fa-solid fa-bullhorn"></i>
          </div>
          <h3>Digital Marketing</h3>
          <p>
            Strategi pemasaran digital yang dirancang khusus untuk meningkatkan visibilitas bisnis Anda melalui SEO, 
            Google Ads, dan kampanye media sosial yang efektif serta terukur.
          </p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="service-item position-relative">
          <div class="icon">
            <i class="fa-solid fa-pen-nib"></i>
          </div>
          <h3>Branding & Identity</h3>
          <p>
            Kami membantu membangun citra merek yang kuat dengan desain logo, panduan visual, dan storytelling 
            yang mencerminkan keunikan bisnis Anda di dunia digital.
          </p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="service-item position-relative">
          <div class="icon">
            <i class="fa-solid fa-paintbrush"></i>
          </div>
          <h3>UI/UX Design</h3>
          <p>
            Desain antarmuka dan pengalaman pengguna yang intuitif, modern, dan mudah digunakan. 
            Kami memastikan setiap interaksi memberikan pengalaman yang menyenangkan bagi pengguna.
          </p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
        <div class="service-item position-relative">
          <div class="icon">
            <i class="fa-solid fa-video"></i>
          </div>
          <h3>Content Creation</h3>
          <p>
            Produksi konten kreatif mulai dari foto, video, desain grafis, hingga copywriting yang relevan dan menarik 
            untuk mendukung strategi pemasaran digital Anda.
          </p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
        <div class="service-item position-relative">
          <div class="icon">
            <i class="fa-solid fa-chart-line"></i>
          </div>
          <h3>Social Media Management</h3>
          <p>
            Mengelola akun media sosial bisnis Anda secara profesional dengan perencanaan konten, 
            analisis performa, dan strategi untuk meningkatkan engagement serta awareness.
          </p>
        </div>
      </div>

    </div>
  </div>

</section>
<!-- /Services Section -->

<!-- Features Section -->
<section id="features-cards" class="features-cards section">

  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <h3>Kreativitas Tanpa Batas</h3>
        <p>Kami menciptakan solusi digital yang unik dan relevan dengan karakter bisnis Anda.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check2"></i> <span>Desain orisinal dan menarik</span></li>
          <li><i class="bi bi-check2"></i> <span>Strategi kreatif berbasis riset</span></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <h3>Tepat Waktu & Efisien</h3>
        <p>Setiap proyek dikerjakan dengan perencanaan matang dan manajemen waktu yang baik.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check2"></i> <span>Proses terstruktur</span></li>
          <li><i class="bi bi-check2"></i> <span>Komunikasi cepat & transparan</span></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <h3>Solusi Tepat Guna</h3>
        <p>Kami mengutamakan hasil yang efektif dan efisien untuk kebutuhan digital Anda.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check2"></i> <span>Riset pasar dan target audiens</span></li>
          <li><i class="bi bi-check2"></i> <span>Strategi berbasis data</span></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <h3>Profesional dan Berpengalaman</h3>
        <p>Tim kami terdiri dari profesional muda yang berpengalaman di dunia digital dan kreatif.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check2"></i> <span>Tim ahli di bidangnya</span></li>
          <li><i class="bi bi-check2"></i> <span>Konsultasi dan pendampingan penuh</span></li>
        </ul>
      </div>

    </div>
  </div>

</section>
<!-- /Features Section -->

<!-- Testimonials Section -->
{{-- <section id="testimonials" class="testimonials section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": { "delay": 5000 },
          "slidesPerView": "auto",
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          },
          "breakpoints": {
            "320": { "slidesPerView": 1, "spaceBetween": 40 },
            "1200": { "slidesPerView": 2, "spaceBetween": 20 }
          }
        }
      </script>

      <div class="swiper-wrapper">

        <div class="swiper-slide">
          <div class="testimonial-wrap">
            <div class="testimonial-item">
              <img src="{{ asset('assets/img/testimonials/testimonials-1.jpg') }}" class="testimonial-img" alt="">
              <h3>Rizky Pratama</h3>
              <h4>Owner - Coffee Space</h4>
              <p>
                <i class="bi bi-quote quote-icon-left"></i>
                <span>
                  PT Kreativa Digital Agency membantu bisnis kami membangun identitas digital yang kuat. 
                  Website dan konten sosial medianya keren banget, hasilnya melampaui ekspektasi!
                </span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="testimonial-wrap">
            <div class="testimonial-item">
              <img src="{{ asset('assets/img/testimonials/testimonials-2.jpg') }}" class="testimonial-img" alt="">
              <h3>Sinta Ayu</h3>
              <h4>Marketing Manager - Techno ID</h4>
              <p>
                <i class="bi bi-quote quote-icon-left"></i>
                <span>
                  Profesional, komunikatif, dan hasilnya luar biasa. Kampanye digital yang mereka jalankan 
                  benar-benar meningkatkan engagement kami secara signifikan.
                </span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>
          </div>
        </div>

      </div>
      <div class="swiper-pagination"></div>
    </div>

  </div>
</section> --}}
<!-- /Testimonials Section -->
@endsection
