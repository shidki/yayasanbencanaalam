<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Yayasan Bencana Alam</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    <style>
  .card {
    background: white;
    border-radius: 10px;
    transition: 0.3s ease;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  }
</style>

  </style>
</head>

<body class="portfolio-details-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="/" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename"><span>Yayasan</span> Bencana Alam</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="/">Beranda</a></li>
          <li class="dropdown">
            <a href="#" class="active"><span>Yayasan Bencana ALam Indonesia</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="/tentang">Tentang Kami</a></li>
              <li><a href="/visimisi">Visi Misi</a></li>
              <li><a href="/struktur">Struktur Organisasi</a></li>
              <li><a href="/kebijakan">Kebijakan Kami</a></li>
            </ul>
          </li>
          <li class="dropdown">
            <a href="#"><span>Program Kami</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="/distribusi">Distribusi Bantuan Darurat</a></li>
              <li class="dropdown">
                <a href="#"><span>Rehabilitasi & Rekonstruksi</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="/pemulihan/infra">Pemulihan Infrastruktur</a></li>
                  <li><a href="/bantuanHunian">Bantuan Hunian Sementara</a></li>
                  <li><a href="/pendampinganPsikososial">Pendampingan Psikososial</a></li>
                </ul>
              </li>
              <li><a href="/dapurUmum">Dapur Umum & Posko Kesehatank</a></li>
            </ul>
          </li>

          <li><a href="/galeri">Galeri</a></li>
          <li><a href="/kontak">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background">
      <div class="container position-relative">
        <h1>STRUKTUR</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="/">Beranda</a></li>
            <li class="current">STRUKTUR</li>
          </ol>
        </nav>
      </div>
    </div>

    <section id="struktur-organisasi" class="py-12 bg-gray-50">
  <div class="container mx-auto px-4">
    <div class="text-center mb-10">
      <h2 class="text-3xl font-bold mb-2 text-gray-800">Struktur Organisasi</h2>
      <p class="text-gray-600">Berikut adalah struktur pengurus Yayasan Bencana Alam Indonesia</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
      <!-- Ketua -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden text-center p-4">
        <img src="{{ asset('assets/img/person/founder.png') }}" alt="Ketua" class="w-32 h-32 mx-auto rounded-full object-cover mb-4">
        {{-- <img src="{{ asset('assets/img/person/founder.png') }}" class="testimonial-img" alt=""> --}}
        <h3 class="text-xl font-semibold text-gray-800">Muhamad Kuswandi</h3>
        <p class="text-gray-500">Pendiri Yayasan</p>
      </div>

      <!-- Wakil Ketua -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden text-center p-4">
        <img src="/images/wakil.jpg" alt="Wakil Ketua" class="w-32 h-32 mx-auto rounded-full object-cover mb-4">
        <h3 class="text-xl font-semibold text-gray-800">Siti Rahmawati</h3>
        <p class="text-gray-500">Wakil Ketua</p>
      </div>

      <!-- Sekretaris -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden text-center p-4">
        <img src="/images/sekretaris.jpg" alt="Sekretaris" class="w-32 h-32 mx-auto rounded-full object-cover mb-4">
        <h3 class="text-xl font-semibold text-gray-800">Andi Nugroho</h3>
        <p class="text-gray-500">Sekretaris</p>
      </div>

      <!-- Bendahara -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden text-center p-4">
        <img src="/images/bendahara.jpg" alt="Bendahara" class="w-32 h-32 mx-auto rounded-full object-cover mb-4">
        <h3 class="text-xl font-semibold text-gray-800">Rina Kurnia</h3>
        <p class="text-gray-500">Bendahara</p>
      </div>

      <!-- Tambahkan struktur lainnya sesuai kebutuhan -->
    </div>
  </div>
</section>

  </main>

  <footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="/" class="d-flex align-items-center">
            <span class="sitename">Yayasan Bencana Alam</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Depok, Jawa Barat</p>
            <p>Indonesia</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-12">
          <h4>Hubungi Kami</h4>
          <p class="mt-3"><span>+62 812-9352-1188</span></p>
          <p> <span>yayasanpenanggulanganbencana@gmail.com</span></p>
        </div>
    <div class="container copyright text-center mt-4">
      <p>© <span>2025</span> <strong class="px-1 sitename">Yayasan Bencana Alam Indonesia</strong></p>
    </div>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset("assets/vendor/bootstrap/js/bootstrap.bundle.min.js") }}"></script>
  <script src="{{ asset("assets/vendor/php-email-form/validate.js") }}"></script>
  <script src="{{ asset("assets/vendor/aos/aos.js") }}"></script>
  <script src="{{ asset("assets/vendor/purecounter/purecounter_vanilla.js") }}"></script>
  <script src="{{ asset("assets/vendor/swiper/swiper-bundle.min.js") }}"></script>
  <script src="{{ asset("assets/vendor/glightbox/js/glightbox.min.js") }}"></script>
  <script src="{{ asset("assets/vendor/imagesloaded/imagesloaded.pkgd.min.js") }}"></script>
  <script src="{{ asset("assets/vendor/isotope-layout/isotope.pkgd.min.js") }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset("assets/js/main.js") }}"></script>

</body>

</html>