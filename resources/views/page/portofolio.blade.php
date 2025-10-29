@extends('layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url({{ asset('assets/img/navbar-bg.jpeg') }});">
      <div class="container position-relative">
        <h1>Portofolio</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li class="current">Portofolio</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Projects Section -->
    <section id="projects" class="projects section" style="padding-bottom: 120px;">

      <div class="container">

        <!-- Section Title -->
        <div class="section-title text-center mb-5">
          <p>Beberapa hasil karya unggulan PT Kreativa Digital Agency dalam membangun identitas digital, branding, serta strategi pemasaran online untuk berbagai klien dari berbagai industri.</p>
        </div>

        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
          
          <!-- porto 1 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto1.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Website CoffeeGround</h4>
            <p>Website e-commerce untuk brand kopi lokal dengan tampilan modern dan interaktif.</p>
            <a href="{{ asset('assets/img/projects/porto1.png') }}" title="Website CoffeeGround" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/1') }}" class="details-link"><i class="bi bi-link-45deg"></i></a>

          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 2 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto2.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>UI/UX Branding GoEdu</h4>
            <p>Desain identitas visual dan pengalaman pengguna untuk platform edukasi digital.</p>
            <a href="{{ asset('assets/img/projects/porto2.png') }}" title="UI/UX Branding GoEdu" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/2') }}" class="details-link"><i class="bi bi-link-45deg"></i></a>

          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 3 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto3.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Design Digital Campaign</h4>
            <p>Perancangan kampanye visual untuk meningkatkan engagement di media sosial.</p>
            <a href="{{ asset('assets/img/projects/porto3.png') }}" title="Design Digital Campaign" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/3') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 4 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto4.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>UI/UX Design AppSolar</h4>
            <p>Desain antarmuka mobile app untuk monitoring energi surya secara real-time.</p>
            <a href="{{ asset('assets/img/projects/porto4.png') }}" title="UI/UX Design AppSolar" data-gallery="portfolio-gallery-book" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/4') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 5 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto6.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Website Travelku</h4>
            <p>Redesain website agen wisata agar lebih dinamis dan mudah digunakan.</p>
            <a href="{{ asset('assets/img/projects/porto6.png') }}" title="Website Travelku" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/5') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 6 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto5.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Content Production Unifood</h4>
            <p>Produksi video dan foto promosi untuk media sosial dan iklan digital.</p>
            <a href="{{ asset('assets/img/projects/porto5.png') }}" title="iklan digital Unifood" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/6') }}" class="details-link"><i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 7 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto7.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Website & Aplikasi Mobile — UrbanMart</h4>
            <p>Pengembangan website dan aplikasi belanja online untuk brand retail UrbanMart.</p>
            <a href="{{ asset('assets/img/projects/porto7.png') }}" title="Website & Aplikasi Mobile UrbanMart" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/7') }}" class="details-link"><i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 8 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto8.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Aplikasi Mobile — GoHealth+</h4>
            <p>Aplikasi layanan kesehatan digital untuk pemantauan dan konsultasi online.</p>
            <a href="{{ asset('assets/img/projects/porto8.png') }}" title="Aplikasi Mobile GoHealth+" data-gallery="portfolio-gallery-book" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/8') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div><!-- End Portfolio Item -->

      <!-- porto 9 -->
      <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
        <div class="portfolio-content h-100">
          <img src="{{ asset('assets/img/projects/porto9.png') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Website — SmartProperty</h4>
            <p>Website properti dengan fitur pencarian interaktif dan manajemen listing real-time.</p>
            <a href="{{ asset('assets/img/projects/porto9.png') }}" title="Website SmartProperty" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
            <a href="{{ url('/portfolio/9') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
          </div>
        </div>
      </div>
<!-- End Portfolio Item -->


        </div><!-- End Portfolio Container -->

      </div>

    </section>
    <!-- /Projects Section -->

@endsection
