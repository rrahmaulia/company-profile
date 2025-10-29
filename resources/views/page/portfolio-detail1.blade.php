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
        <li class="current">Website CoffeeGround</li>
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
          <img src="{{ asset('assets/img/projects/porto1.png') }}" class="img-fluid rounded-3 shadow-sm" alt="Website CoffeeGround">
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
          <h2 class="fw-bold mb-3">Website CoffeeGround</h2>
          <p>
            Website e-commerce yang dirancang untuk brand kopi lokal <strong>CoffeeGround</strong>. 
            Tujuannya adalah menciptakan pengalaman berbelanja kopi yang modern dan mudah digunakan 
            oleh pelanggan di seluruh Indonesia.
          </p>

          <p>
            Website ini menampilkan katalog produk dengan foto berkualitas tinggi, fitur keranjang belanja, 
            sistem pembayaran aman, dan halaman profil pelanggan. Tim <strong>Kreativa Digital Agency</strong> 
            juga menambahkan sentuhan desain yang hangat dan elegan untuk mencerminkan karakter brand kopi lokal.
          </p>

          <blockquote class="p-4 bg-light border-start border-4 border-primary rounded-3 mt-4">
            <i class="bi bi-quote quote-icon-left"></i>
            <span>“Kreativa Digital Agency membantu kami membangun website profesional yang meningkatkan penjualan kami secara signifikan.”</span>
            <i class="bi bi-quote quote-icon-right"></i>
            <div class="mt-2 fw-semibold">— CoffeeGround Team</div>
          </blockquote>

          <p class="mt-4">
            Setelah peluncuran, website ini mencatat peningkatan penjualan sebesar <strong>35%</strong> dan 
            menjadi kanal utama pemasaran produk CoffeeGround secara online.
          </p>
        </div>
      </div>

      <!-- Info Project -->
      <div class="col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="portfolio-info bg-light p-4 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3">Informasi Proyek</h3>
          <ul class="list-unstyled">
            <li><strong>Kategori:</strong> Website Development</li>
            <li><strong>Klien:</strong> CoffeeGround Indonesia</li>
            <li><strong>Tanggal:</strong> 10 Juli 2025</li>
            <li><strong>URL:</strong> <a href="https://coffeeground.id" target="_blank">coffeeground.id</a></li>
          </ul>
          
        </div>
      </div>

    </div>

  </div>

</section>
<!-- /Project Details Section -->

@endsection
