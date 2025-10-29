@extends('layouts.app')

@section('content')
<div class="page-title dark-background" style="background-image: url({{ asset('assets/img/navbar-bg.jpeg') }});">
  <div class="container position-relative">
    <h1>Detail Proyek</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li><a href="{{ url('/portfolio') }}">Portofolio</a></li>
        <li class="current">SmartProperty</li>
      </ol>
    </nav>
  </div>
</div>

<section id="project-details" class="project-details section py-5">
  <div class="container" data-aos="fade-up">

    <div class="portfolio-details-slider swiper init-swiper mb-5">
      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/projects/porto9.png') }}" class="img-fluid rounded-3 shadow-sm" alt="SmartProperty">
        </div>
      </div>
    </div>

    <div class="row justify-content-between gy-5">
      <div class="col-lg-8">
        <div class="portfolio-description">
          <h2 class="fw-bold mb-3">SmartProperty</h2>
          <p>
            Website SmartProperty membantu agen properti dalam mengelola listing rumah dan apartemen. 
            Kami membangun sistem pencarian pintar dengan filter harga, lokasi, dan tipe properti.
          </p>
          <p>
            Desain yang bersih dan profesional membantu calon pembeli menemukan properti impian dengan mudah, 
            didukung fitur peta interaktif berbasis Google Maps.
          </p>

          <blockquote class="p-4 bg-light border-start border-4 border-primary rounded-3 mt-4">
            <i class="bi bi-quote quote-icon-left"></i>
            <span>“SmartProperty kini jadi salah satu portal properti paling mudah digunakan.”</span>
            <i class="bi bi-quote quote-icon-right"></i>
            <div class="mt-2 fw-semibold">— SmartProperty Team</div>
          </blockquote>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="portfolio-info bg-light p-4 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3">Informasi Proyek</h3>
          <ul class="list-unstyled">
            <li><strong>Kategori:</strong> Web Application</li>
            <li><strong>Klien:</strong> SmartProperty Group</li>
            <li><strong>Tanggal:</strong> 15 Februari 2025</li>
            <li><strong>URL:</strong> <a href="#">smartproperty.id</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
