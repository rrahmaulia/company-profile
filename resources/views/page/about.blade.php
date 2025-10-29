@extends('layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url({{ asset('assets/img/navbar-bg.jpeg') }});">
      <div class="container position-relative">
        <h1>Tentang</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li class="current">Tentang</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- About Section -->
    <section id="about" class="about section">

    <div class="container">

      <div class="row position-relative">

        <div class="col-lg-7 about-img" data-aos="zoom-out" data-aos-delay="200">
          <img src="{{ asset('assets/img/about1.png') }}" alt="Tentang Kami">
        </div>

        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
          <h2 class="inner-title">Tentang Kami</h2>
          <div class="our-story">
            <p>
              PT Kreativa Digital Agency adalah perusahaan yang bergerak di bidang layanan digital kreatif.
              Kami berdedikasi untuk membantu bisnis bertransformasi di era digital melalui strategi pemasaran,
              desain visual, dan teknologi inovatif yang relevan dengan perkembangan zaman.
            </p>
            <ul>
              <li><i class="bi bi-check-circle"></i> <span>Berpengalaman dalam pengembangan website dan brand digital.</span></li>
              <li><i class="bi bi-check-circle"></i> <span>Tim kreatif dan profesional yang fokus pada hasil terbaik.</span></li>
              <li><i class="bi bi-check-circle"></i> <span>Mengutamakan inovasi, kualitas, dan kepuasan klien.</span></li>
            </ul>
            <p>
              Kami percaya bahwa kombinasi antara kreativitas dan teknologi dapat membawa perubahan besar.
              Dengan semangat kolaboratif, kami terus berinovasi untuk menciptakan solusi digital yang berdampak nyata.
            </p>
          </div>
        </div>

      </div>

    </div>

    </section>
    <!-- /About Section -->

    <!-- Visi Misi Section -->
    <section id="visi-misi" class="visi-misi section py-5">

      <div class="container" data-aos="fade-up">

        <!-- Section Title -->
        <div class="section-title text-center mb-5">
          <h2>Visi & Misi</h2>
          <p>Kami berkomitmen untuk menjadi mitra digital terbaik bagi setiap bisnis yang ingin berkembang di era modern.</p>
        </div>
        <!-- End Section Title -->

        <div class="row align-items-start justify-content-center gy-4">

          <!-- Visi -->
          <div class="col-lg-6 col-md-12" data-aos="fade-right" data-aos-delay="100">
            <h3 class="fw-bold mb-3 text-uppercase text-tosca">Visi</h3>
            <p>
              Menjadi digital agency terdepan di Indonesia yang mampu menginspirasi, mendampingi, dan membantu bisnis dari berbagai sektor 
              untuk bertransformasi secara menyeluruh ke dunia digital melalui inovasi, kreativitas, dan teknologi berkelanjutan.
              Kami berkomitmen untuk menciptakan ekosistem digital yang inklusif dan adaptif, di mana setiap ide dapat tumbuh menjadi solusi yang berdampak nyata bagi masyarakat. 
              
            </p>

          </div>

          <!-- Misi -->
          <div class="col-lg-6 col-md-12" data-aos="fade-left" data-aos-delay="200">
            <h3 class="fw-bold mb-3 text-uppercase text-tosca">Misi</h3>
            <ul>
              <li>Memberikan layanan digital berkualitas tinggi yang berfokus pada hasil dan kepuasan klien.</li>
              <li>Menggabungkan kreativitas, strategi, dan teknologi dalam setiap proyek.</li>
              <li>Membangun hubungan jangka panjang dengan klien melalui kepercayaan dan profesionalisme.</li>
              <li>Mendorong inovasi berkelanjutan untuk menghadapi perkembangan dunia digital.</li>
            </ul>
          </div>

        </div>

      </div>

    </section>
    <!-- /Visi Misi Section -->

@endsection