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
        <li class="current">Website Unifood</li>
      </ol>
    </nav>
  </div>
</div>

<section id="project-details" class="project-details section py-5">
  <div class="container" data-aos="fade-up">

    <div class="portfolio-details-slider swiper init-swiper mb-5">
      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/projects/porto5.png') }}" class="img-fluid rounded-3 shadow-sm" alt="Website Unifood">
        </div>
      </div>
    </div>

    <div class="row justify-content-between gy-5">
      <div class="col-lg-8">
        <div class="portfolio-description">
          <h2 class="fw-bold mb-3">Website Unifood</h2>
          <p>
            <strong>Unifood</strong> adalah platform distribusi makanan cepat saji berbasis digital. 
            Kami merancang website dengan konsep cerah, ramah pengguna, dan berfokus pada katalog produk.
          </p>
          <p>
            Sistem ini juga dilengkapi dengan fitur pencarian cepat, integrasi WhatsApp order, 
            serta layout responsif untuk pengalaman pengguna terbaik di semua perangkat.
          </p>

          <blockquote class="p-4 bg-light border-start border-4 border-primary rounded-3 mt-4">
            <i class="bi bi-quote quote-icon-left"></i>
            <span>“Website Unifood menjadi titik balik transformasi digital bagi bisnis kami.”</span>
            <i class="bi bi-quote quote-icon-right"></i>
            <div class="mt-2 fw-semibold">— Tim Marketing Unifood</div>
          </blockquote>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="portfolio-info bg-light p-4 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3">Informasi Proyek</h3>
          <ul class="list-unstyled">
            <li><strong>Kategori:</strong> Website Development</li>
            <li><strong>Klien:</strong> Unifood Group</li>
            <li><strong>Tanggal:</strong> 12 April 2025</li>
            <li><strong>URL:</strong> <a href="#">unifood.co.id</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
