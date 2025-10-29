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
        <li class="current">Design Digital Campaign</li>
      </ol>
    </nav>
  </div>
</div>

<section id="project-details" class="project-details section py-5">
  <div class="container" data-aos="fade-up">

    <div class="portfolio-details-slider swiper init-swiper mb-5">
      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/projects/porto3.png') }}" class="img-fluid rounded-3 shadow-sm" alt="Design Digital Campaign">
        </div>
      </div>
    </div>

    <div class="row justify-content-between gy-5">
      <div class="col-lg-8">
        <div class="portfolio-description">
          <h2 class="fw-bold mb-3">Design Digital Campaign</h2>
          <p>
            Proyek kampanye digital ini berfokus pada perancangan visual promosi produk di media sosial. 
            Tim <strong>Kreativa Digital Agency</strong> menciptakan desain yang dinamis dengan elemen modern, 
            memperkuat brand identity serta meningkatkan engagement audiens.
          </p>

          <p>
            Hasil desain diimplementasikan di berbagai platform seperti Instagram, TikTok, dan YouTube Ads. 
            Setiap elemen visual dioptimalkan untuk ukuran layar dan format konten yang berbeda.
          </p>

          <blockquote class="p-4 bg-light border-start border-4 border-primary rounded-3 mt-4">
            <i class="bi bi-quote quote-icon-left"></i>
            <span>“Kampanye ini berhasil meningkatkan interaksi pengguna hingga 50% di minggu pertama.”</span>
            <i class="bi bi-quote quote-icon-right"></i>
            <div class="mt-2 fw-semibold">— Tim Marketing Klien</div>
          </blockquote>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="portfolio-info bg-light p-4 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3">Informasi Proyek</h3>
          <ul class="list-unstyled">
            <li><strong>Kategori:</strong> Digital Marketing Design</li>
            <li><strong>Klien:</strong> Brand Lokal Nusantara</li>
            <li><strong>Tanggal:</strong> 25 Mei 2025</li>
            <li><strong>Platform:</strong> Instagram, TikTok</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
