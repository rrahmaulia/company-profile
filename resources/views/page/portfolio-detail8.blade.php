@extends('layouts.app')

@section('content')
<div class="page-title dark-background" style="background-image: url({{ asset('assets/img/navbar-bg.jpeg') }});">
  <div class="container position-relative">
    <h1>Detail Proyek</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li><a href="{{ url('/portfolio') }}">Portofolio</a></li>
        <li class="current">GoHealth+ App</li>
      </ol>
    </nav>
  </div>
</div>

<section id="project-details" class="project-details section py-5">
  <div class="container" data-aos="fade-up">

    <div class="portfolio-details-slider swiper init-swiper mb-5">
      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/projects/porto8.png') }}" class="img-fluid rounded-3 shadow-sm" alt="GoHealth+ App">
        </div>
      </div>
    </div>

    <div class="row justify-content-between gy-5">
      <div class="col-lg-8">
        <div class="portfolio-description">
          <h2 class="fw-bold mb-3">GoHealth+ App</h2>
          <p>
            Aplikasi kesehatan berbasis mobile untuk memantau kebugaran pengguna secara real-time. 
            Kami membantu <strong>GoHealth+</strong> menciptakan UI yang segar dan fitur integrasi sensor langkah.
          </p>
          <p>
            Fokus utama proyek ini adalah tampilan yang user-friendly serta performa ringan, 
            agar tetap lancar di berbagai perangkat Android dan iOS.
          </p>

          <blockquote class="p-4 bg-light border-start border-4 border-primary rounded-3 mt-4">
            <i class="bi bi-quote quote-icon-left"></i>
            <span>“Desain dari Kreativa membuat pengguna lebih aktif menggunakan aplikasi.”</span>
            <i class="bi bi-quote quote-icon-right"></i>
            <div class="mt-2 fw-semibold">— GoHealth+ Team</div>
          </blockquote>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="portfolio-info bg-light p-4 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3">Informasi Proyek</h3>
          <ul class="list-unstyled">
            <li><strong>Kategori:</strong> Mobile App Design</li>
            <li><strong>Klien:</strong> GoHealth+</li>
            <li><strong>Tanggal:</strong> 1 Maret 2025</li>
            <li><strong>URL:</strong> <a href="#">gohealthplus.app</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
