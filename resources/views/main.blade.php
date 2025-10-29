@extends('layouts.app')

@section('content')
<main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="info d-flex align-items-center">
        <div class="container">
          <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-8 text-center">
              <h2>Selamat Datang di Kreativa</h2>
              <p>Kami adalah PT Kreativa Digital Agency, agensi digital yang membantu bisnis 
                berkembang melalui strategi pemasaran kreatif, desain visual yang menarik, dan teknologi modern.</p>
              {{-- <a href="#get-started" class="btn-get-started">Get Started</a> --}}
            </div>
          </div>
        </div>
      </div>

      <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

        <div class="carousel-item active">
          <img src="assets/img/hero-carousel/hero1.jpg" alt="">
        </div>

        <div class="carousel-item">
          <img src="assets/img/hero-carousel/hero2.jpg" alt="">
        </div>

        <div class="carousel-item">
          <img src="assets/img/hero-carousel/hero3.jpg" alt="">
        </div>

        <div class="carousel-item">
          <img src="assets/img/hero-carousel/hero4.jpg" alt="">
        </div>

        <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
          <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>

      </div>

    </section>
    <!-- /Hero Section -->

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

            <div class="watch-video d-flex align-items-center position-relative">
              
              <a href="{{ route('about') }}" class="stretched-link">Selengkapnya...</a>

            </div>
          </div>
        </div>

      </div>

    </div>

    </section>
    <!-- /About Section -->

    <!-- Services Section -->
    <section id="services" class="services section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Layanan Kami</h2>
      <p>Kami menyediakan berbagai solusi digital kreatif untuk membantu bisnis Anda tumbuh dan berkembang di era digital.</p>
    </div>
    <!-- End Section Title -->

    <div class="container">

      <div class="row gy-4">

        <!-- Service 1 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="service-item position-relative">
            <div class="icon">
              <i class="fa-solid fa-globe"></i>
            </div>
            <h3>Web Development</h3>
            <p>Kami membangun website profesional yang responsif, cepat, dan sesuai kebutuhan bisnis Anda.</p>
          </div>
        </div><!-- End Service Item -->

        <!-- Service 2 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="service-item position-relative">
            <div class="icon">
              <i class="fa-solid fa-bullhorn"></i>
            </div>
            <h3>Digital Marketing</h3>
            <p>Meningkatkan visibilitas dan penjualan melalui strategi SEO, iklan digital, dan media sosial yang efektif.</p>
          </div>
        </div><!-- End Service Item -->

        <!-- Service 3 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="service-item position-relative">
            <div class="icon">
              <i class="fa-solid fa-pen-nib"></i>
            </div>
            <h3>Branding & Identity</h3>
            <p>Membantu bisnis Anda tampil menonjol dengan desain logo dan identitas merek yang kuat dan konsisten.</p>
          </div>
        </div><!-- End Service Item -->

      </div><!-- End Row -->

      <!-- Tombol Selengkapnya -->
<div class="text-end mt-4" data-aos="fade-up" data-aos-delay="400">
  <a href="{{ route('services') }}" 
     class="btn px-4 py-2 text-white" 
     style="background-color: #00BFA6; border-radius: 30px; border: none;">
    Selengkapnya <i class="bi bi-arrow-right"></i>
  </a>
</div>


    </div>

    </section>
    <!-- /Services Section -->


    <!-- Portfolio Section -->
      <section id="projects" class="projects section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Portfolio</h2>
          <p>Kami telah membantu berbagai brand membangun kehadiran digital mereka melalui desain kreatif, website profesional, dan strategi marketing yang berdampak.</p>
        </div>
        <!-- End Section Title -->

        <div class="container position-relative">

          <!-- Portfolio Carousel Wrapper -->
          <div class="portfolio-carousel d-flex flex-nowrap overflow-auto pb-3" data-aos="fade-up" data-aos-delay="200">
            
            <!-- Portfolio Item 1 -->
            <div class="portfolio-item flex-shrink-0 me-3" style="width: 300px;">
              <div class="portfolio-content">
                <img src="{{ asset('assets/img/projects/porto1.png') }}" class="img-fluid rounded" alt="Website CoffeeGround">
                <div class="portfolio-info mt-2">
                  <h4>Website CoffeeGround</h4>
                  <p>Desain dan pengembangan website e-commerce kopi lokal.</p>
                </div>
              </div>
            </div>

            <!-- Portfolio Item 2 -->
            <div class="portfolio-item flex-shrink-0 me-3" style="width: 300px;">
              <div class="portfolio-content">
                <img src="{{ asset('assets/img/projects/porto2.png') }}" class="img-fluid rounded" alt="Branding GoEdu">
                <div class="portfolio-info mt-2">
                  <h4>Branding GoEdu</h4>
                  <p>Pembuatan logo dan panduan brand identity untuk startup edukasi.</p>
                </div>
              </div>
            </div>

            <!-- Portfolio Item 3 -->
            <div class="portfolio-item flex-shrink-0 me-3" style="width: 300px;">
              <div class="portfolio-content">
                <img src="{{ asset('assets/img/projects/porto3.png') }}" class="img-fluid rounded" alt="Digital Campaign #PastiOnline">
                <div class="portfolio-info mt-2">
                  <h4>Digital Campaign #PastiOnline</h4>
                  <p>Kampanye media sosial untuk meningkatkan brand awareness.</p>
                </div>
              </div>
            </div>

            <!-- Portfolio Item 4 -->
            <div class="portfolio-item flex-shrink-0 me-3" style="width: 300px;">
              <div class="portfolio-content">
                <img src="{{ asset('assets/img/projects/porto4.png') }}" class="img-fluid rounded" alt="UI/UX Design AppSolar">
                <div class="portfolio-info mt-2">
                  <h4>UI/UX Design AppSolar</h4>
                  <p>Perancangan antarmuka aplikasi energi surya berbasis mobile.</p>
                </div>
              </div>
            </div>

            <!-- Portfolio Item 5 -->
            <div class="portfolio-item flex-shrink-0 me-3" style="width: 300px;">
              <div class="portfolio-content">
                <img src="{{ asset('assets/img/projects/porto5.png') }}" class="img-fluid rounded" alt="Website Travelku">
                <div class="portfolio-info mt-2">
                  <h4>Website Travelku</h4>
                  <p>Redesain website agen perjalanan agar lebih modern dan menarik.</p>
                </div>
              </div>
            </div>


        </div>

      </section>
    <!-- /Portfolio Section -->
</main>

@section('scripts')
<style>
.portfolio-carousel {
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
}

.portfolio-carousel::-webkit-scrollbar {
    height: 6px;
}

.portfolio-carousel::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.portfolio-carousel::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.portfolio-carousel::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const portfolioCarousel = document.querySelector('.portfolio-carousel');
    let scrollPosition = 0;
    let scrollDirection = 1; // 1 untuk ke kanan, -1 untuk ke kiri
    let isHovered = false;
    
    if (portfolioCarousel) {
        // Fungsi untuk auto scroll
        function autoScroll() {
            if (isHovered) return; // Hentikan auto scroll saat hover
            
            const scrollStep = 2; // Pixel per step (semakin besar semakin cepat)
            const maxScroll = portfolioCarousel.scrollWidth - portfolioCarousel.clientWidth;
            
            scrollPosition += scrollStep * scrollDirection;
            
            // Jika sudah mencapai ujung kanan, ubah arah ke kiri
            if (scrollPosition >= maxScroll) {
                scrollDirection = -1;
            }
            // Jika sudah mencapai ujung kiri, ubah arah ke kanan
            else if (scrollPosition <= 0) {
                scrollDirection = 1;
            }
            
            portfolioCarousel.scrollTo({
                left: scrollPosition,
                behavior: 'smooth'
            });
        }
        
        // Jalankan auto scroll setiap 50ms (lebih smooth)
        const scrollInterval = setInterval(autoScroll, 50);
        
        // Pause auto scroll saat hover
        portfolioCarousel.addEventListener('mouseenter', function() {
            isHovered = true;
        });
        
        // Resume auto scroll saat tidak hover
        portfolioCarousel.addEventListener('mouseleave', function() {
            isHovered = false;
        });
        
        // Update scroll position saat user manual scroll
        portfolioCarousel.addEventListener('scroll', function() {
            if (!isHovered) {
                scrollPosition = portfolioCarousel.scrollLeft;
            }
        });
        
        // Cleanup interval saat halaman di-unload
        window.addEventListener('beforeunload', function() {
            clearInterval(scrollInterval);
        });
    }
});
</script>
@endsection
@endsection