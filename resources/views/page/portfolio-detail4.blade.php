@extends('layouts.app')

@section('content')
<div class="page-title dark-background" style="background-image: url({{ asset('assets/img/navbar-bg.jpeg') }});">
  <div class="container position-relative">
    <h1>Detail Proyek</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li><a href="{{ url('/portfolio') }}">Portofolio</a></li>
        <li class="current">UI/UX Design AppSolar</li>
      </ol>
    </nav>
  </div>
</div>

<section id="project-details" class="project-details section py-5">
  <div class="container" data-aos="fade-up">

    <div class="portfolio-details-slider swiper init-swiper mb-5">
      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/projects/porto4.png') }}" class="img-fluid rounded-3 shadow-sm" alt="AppSolar">
        </div>
      </div>
    </div>

    <div class="row justify-content-between gy-5">
      <div class="col-lg-8">
        <div class="portfolio-description">
          <h2 class="fw-bold mb-3">UI/UX Design AppSolar</h2>
          <p>
            <strong>AppSolar</strong> merupakan aplikasi monitoring energi surya yang menampilkan data real-time 
            terkait penggunaan dan efisiensi energi. Kami merancang UI/UX yang minimalis dan intuitif agar mudah digunakan oleh semua kalangan.
          </p>

          <p>
            Tampilan dashboard interaktif memudahkan pengguna melacak performa panel surya, 
            termasuk grafik statistik dan notifikasi cerdas.
          </p>

          <blockquote class="p-4 bg-light border-start border-4 border-primary rounded-3 mt-4">
            <i class="bi bi-quote quote-icon-left"></i>
            <span>“Desain baru AppSolar membuat pengguna lebih cepat memahami data mereka.”</span>
            <i class="bi bi-quote quote-icon-right"></i>
            <div class="mt-2 fw-semibold">— AppSolar Development Team</div>
          </blockquote>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="portfolio-info bg-light p-4 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3">Informasi Proyek</h3>
          <ul class="list-unstyled">
            <li><strong>Kategori:</strong> UI/UX Design</li>
            <li><strong>Klien:</strong> AppSolar Energy</li>
            <li><strong>Tanggal:</strong> 5 Juni 2025</li>
            <li><strong>URL:</strong> <a href="#">appsolar.id</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
