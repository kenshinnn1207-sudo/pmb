<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>eLEARNING - eLearning HTML Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('elearning/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('elearning/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('elearning/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('elearning/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center bg-white">
        <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top bg-white p-0 shadow">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-lg-5 px-4">
            <h1 class="text-success m-0"><img class="" style="height: 60px;"
                    src="{{ asset('elearning/img/logo.png') }}" alt=""></img><span class="d-none d-md-inline">
                    MA FATHUL HIDAYAH</span>
                <span class="d-inline d-md-none">MAFH</span>
            </h1>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-collapse collapse" id="navbarCollapse">
            <div class="navbar-nav p-lg-0 ms-auto p-4">
                <a href="index.html" class="nav-item nav-link active">Home</a>
                <a href="#about" class="nav-item nav-link">About</a>
                <a href="#program" class="nav-item nav-link">Program</a>
                <a href="#ekstra" class="nav-item nav-link">Ekstra</a>
                <a href="#pmb" class="nav-item nav-link">PMB</a>
            </div>
            <a href="" class="btn btn-secondary px-lg-5 d-none d-lg-block py-4">Join Now<i
                    class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid mb-5 p-0">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('elearning/img/baner-2.jpeg') }}" alt="">
                <div class="position-absolute w-100 h-100 d-flex align-items-center start-0 top-0"
                    style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-success text-uppercase animated slideInDown mb-3">Madrasah Aliyah Fathul
                                    Hidayah
                                </h5>
                                <h1 class="display-3 animated slideInDown text-white">PMB 2027 PENERIMAAN MURID BARU
                                </h1>
                                <h3 class="display-6 animated slideInDown text-white">TAHUN AJARAN 2027/2028</h3>
                                <p class="fs-5 mb-4 pb-2 text-white">Menjadi pusat lahirnya generasi santri unggul yang
                                    berilmu, berakhlak, berbudaya riset, terampil, berwawasan global dan berjiwa
                                    pemimpin.</p>
                                <a href=""
                                    class="btn btn-secondary py-md-3 px-md-5 animated slideInLeft me-3">Read
                                    More</a>
                                <a href="" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join
                                    Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('elearning/img/baner-1.png') }}" alt="">

            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('elearning/img/baner-3.png') }}" alt="">

            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item h-100 pt-3 text-center">
                        <div class="p-4">
                            <i class="fa fa-3x fa-graduation-cap text-success mb-4"></i>
                            <h5 class="mb-3">Terakreditas A</h5>
                            <p>SK. No. 029/BSANP/K/SK/2026</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item h-100 pt-3 text-center">
                        <div class="p-4">
                            <i class="fa fa-3x fa-globe text-success mb-4"></i>
                            <h5 class="mb-3">Penylenggara MA Plus Keterampilan</h5>
                            <p>SK. Dirjend Pendis No. 2851 Tahun 2020</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item h-100 pt-3 text-center">
                        <div class="p-4">
                            <i class="fa fa-3x fa-home text-success mb-4"></i>
                            <h5 class="mb-3">Penyelenggara Madrasah Riset</h5>
                            <p>SK. Dirjend Penidis No. 5767 Tahun 2020</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100"
                            src="{{ asset('elearning/img/visi.png') }}" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 id="about" class="section-title text-success bg-white pe-3 text-start">Tentang Kita</h6>
                    <h1 class="mb-4">VISI MA FATHUL HIDAYAH</h1>
                    <p class="mb-4">Menjadi pusat lahirnya generasi santri unggul yang berilmu, berakhlak, berbudaya
                        riset, terampil, berwawasan global dan berjiwa pemimpin.</p>
                    <p class="mb-4">PROGRAM PENUNJANG :</p>
                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Strengthening the
                                Leading Program
                                (Penguatan Program Unggulan)</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Praktik Studi
                                Lapangan (Kunjungan Industri
                                dan Kunjungan Kampus)</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Student Spectacular
                                Show (Apresiasi Program Unggulan)</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Expo Kampus dan
                                Pendampingan Studi Lanjut PTN</p>
                        </div>
                    </div>
                    <a class="btn btn-secondary mt-2 px-5 py-3" href="">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Categories Start -->
    <div class="container-xxl category py-5">
        <div class="container">
            <div class="wow fadeInUp text-center" data-wow-delay="0.1s">
                <h6 id="program" class="section-title text-success bg-white px-3 text-center">PROGRAM</h6>
                <h1 class="mb-5">Program Unggulan</h1>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Tahfidz Qur'an</h5>
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.
                            </p>
                            <a href="#" class="btn btn-secondary">Go somewhere</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Tahfidz Alfiyah & Baca Kitab Kuning</h5>
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.
                            </p>
                            <a href="#" class="btn btn-secondary">Go somewhere</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Mastering Bahasa Inggris & Arab</h5>
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.
                            </p>
                            <a href="#" class="btn btn-secondary">Go somewhere</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl category py-5">
        <div class="container">
            <div class="wow fadeInUp text-center" data-wow-delay="0.1s">
                <h6 class="section-title text-success bg-white px-3 text-center">PROGRAM</h6>
                <h1 class="mb-5">Program Keterampilan & Riset</h1>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Program Keterampilan</h5>
                            <div class="row gy-2 gx-4 mb-4">
                                <div class="row-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Multimedia
                                    </p>
                                </div>
                                <div class="row-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Tata Busana
                                    </p>
                                </div>
                            </div>
                            <a href="#" class="btn btn-secondary">Go somewhere</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Program Riset</h5>
                            <div class="row gy-2 gx-4 mb-4">
                                <div class="row-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>KIR (Karya
                                        Ilmiah Remaja)</p>
                                </div>
                                <div class="row-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>OMI Riset</p>
                                </div>
                            </div>
                            <a href="#" class="btn btn-secondary">Go somewhere</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl category py-5">
        <div class="container">
            <div class="wow fadeInUp text-center" data-wow-delay="0.1s">
                <h6 id="ekstra" class="section-title text-success bg-white px-3 text-center">EKSTRA</h6>
                <h1 class="mb-5">Ekstrakulikuler</h1>
            </div>
            <div class="row row-cols-1 row-cols-md-4 g-4">
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/multimedia.jpeg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Multimedia</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/menjahid.jpeg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Menjahit</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/pramuka.jpeg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Kepramukaan</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/kir.jpeg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Karya Ilmia Remaja</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/paskibra.jpeg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Paskibra</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/teater.png') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Teater Seni</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/futsal.jpeg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Futsal</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('elearning/img/silat.jpeg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Pencak Silat</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Categories Start -->


    <!-- Courses Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="wow fadeInUp text-center" data-wow-delay="0.1s">
                <h6 id="prestasi" class="section-title text-success bg-white px-3 text-center">PRESTASI</h6>
                <h1 class="mb-5">Prestasi Populer</h1>
            </div>
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="table-success">Jenis Lomba</th>
                            <th scope="col" class="table-success">Prestasi</th>
                            <th scope="col" class="table-success">Tingkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="w-50">Olimpiade Fisika UM</td>
                            <td>Juara harapan 5 (Golden Tiket masuk UM)</td>
                            <td>Nasional</td>
                        </tr>
                        <tr>
                            <td>Olimpiade Fisika UM</td>
                            <td>Semifinalis (Golden Tiket masuk UM)</td>
                            <td>Nasional</td>
                        </tr>
                        <tr>
                            <td>Olimpiade Kimia UNESA (OKI XIV se-Jawa Bali)</td>
                            <td>Semifinalis</td>
                            <td>Nasional</td>
                        </tr>
                        <tr>
                            <td>Gerak Jalan</td>
                            <td>Juara 1</td>
                            <td>Kecamatan</td>
                        </tr>
                        <tr>
                            <td>Gerak Jalan</td>
                            <td>Juara 2</td>
                            <td>Kecamatan</td>
                        </tr>
                        <tr>
                            <td>Expo di EXTRANAS 2026</td>
                            <td>Kategori Variatif</td>
                            <td>Nasional</td>
                        </tr>
                        <tr>
                            <td>Video Profil Madrasah Extranas 2026</td>
                            <td>Kategori Emas</td>
                            <td>Nasional</td>
                        </tr>
                        <tr>
                            <td>OMI (Olimpiade Madrasah Indonesia) Mapel Ekonomi</td>
                            <td>Juara 2</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>OMI (Olimpiade Madrasah Indonesia) Mapel MTK</td>
                            <td>Juara 2</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>Festival Teater Pelajar Garuda 2026 UKM Seni Jenaka</td>
                            <td>Juara 2</td>
                            <td>Jawa Timur</td>
                        </tr>
                        <tr>
                            <td>Lomba Qiroatus Sy'ir dalam acara Event Araby II</td>
                            <td>Juara 2</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>Lomba Qiroatus Sy'ir dalam acara Event Araby II</td>
                            <td>Juara harapan 2</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>Lomba Khitobah dalam acara Event Araby II</td>
                            <td>Juara 2</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>Olimpiade PAI dan Bahasa Arab (OLIMPABA) mapel bahasa arab</td>
                            <td>Juara 1</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>KASL (Kompetesi Akademik dan Sains Lamongan) 2026 MAPEL MATEMATIKA</td>
                            <td>Juara 1</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>KASL (Kompetesi Akademik dan Sains Lamongan) 2026 MAPEL BHS. INDONESIA</td>
                            <td>Juara 2</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>KASL (Kompetesi Akademik dan Sains Lamongan) 2026 MAPEL BHS. INDONESIA</td>
                            <td>Juara harapan 3</td>
                            <td>Kabupaten</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Courses End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="wow fadeInUp text-center" data-wow-delay="0.1s">
                <h6 class="section-title text-success bg-white px-3 text-center">GALERI</h6>
                <h1 class="mb-5">Galeri Prestasi</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar1.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar3.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar4.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar5.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar6.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar7.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar8.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('elearning/img/gambar9.jpeg') }}" alt="">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->

    <div class="container-xxl category py-5">
        <div class="container">
            <div class="wow fadeInUp text-center" data-wow-delay="0.1s">
                <h6 id="pmb" class="section-title text-success bg-white px-3 text-center">PMB</h6>
                <h1 class="mb-5">Penerimaan Murid Baru Tahun 2027/2028</h1>
            </div>

            <div class="card">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title pb-3 text-center">Beasiswa Santri Baru</h5>
                            <div class="row gy-2 gx-4 mb-4">
                                <div class="col-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Beasiswa
                                        Peringkat Kelas</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Beasiswa
                                        Non
                                        Kademik</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Beasiswa
                                        Yatim/Yatim Piatu</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-0"><i class="fa fa-arrow-right text-success me-2"></i>Seleksi
                                        Beasiswa Tahfidz</p>
                                </div>
                            </div>
                            <p class="card-text">Informasi Beasiswa selengkapnya akses pada laman website resmi
                                kami.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-0">
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body pb-0">
                                <h5 class="card-title text-center">Waktu Pendaftaran</h5>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Gelombang 1</th>
                                            <th scope="col">:</th>
                                            <th scope="col">14 Januari - 28 februari 2027</th>
                                        </tr>
                                        <tr>
                                            <th scope="col">Gelombang 2</th>
                                            <th scope="col">:</th>
                                            <th scope="col">1 Maret - 30 April 2027</th>
                                        </tr>
                                        <tr>
                                            <th scope="col">Gelombang 3</th>
                                            <th scope="col">:</th>
                                            <th scope="col">1 Mei - 18 Juli 2027</th>
                                        </tr>
                                    </thead>
                                </table>
                                <p>Gratis Biaya Pendaftaran (Pendaftar di Gelombang 1)</p>
                            </div>
                            <div class="card-body pb-0">
                                <h5 class="card-title text-center">Tempat Pendaftaran</h5>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="align-top">Pendaftaran Online</th>
                                            <th scope="col" class="align-top">:</th>
                                            <th scope="col" class="align-top">14 Januari - 28 februari
                                                2027</th>
                                        </tr>
                                        <tr>
                                            <th scope="col" class="align-top">Pendaftaran Offline</th>
                                            <th scope="col" class="align-top">:</th>
                                            <th scope="col" class="align-top">Pondok Pesantren Fathul
                                                Hidayah Jl.
                                                Imam Bonjol
                                                RT.001 RW.001 Ds. Pangean Kec. Maduran Kab. Lamongan Jawa Timur
                                            </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="card-body pb-0">
                                <h5 class="card-title text-center">Kontak Person</h5>
                                <table class="table text-center">
                                    <thead>
                                        <tr>
                                            <th>0813-3060-6233</th>
                                            <th>0896-3685-8797</th>
                                        </tr>
                                        <tr>
                                            <th>Ust. Ali Zuhud</th>
                                            <th>Ustd. Izzul Islami</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title pb-3 text-center">Syarat Pendaftaran</h5>
                                <table>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>Mengisi
                                            Formulir Pendaftaran</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>Mengisi
                                            Surat Penyatan Siap mengikut aturan Pesantren,
                                            bermaterai 10.000
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>FC
                                            ijazah MTs/SMP 4 Ilembar</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>FC SKL 2
                                            lembar (bagi jiazah yang belum terbit)</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>Pas Foto
                                            3X4 berwarna, berkopiyah/berijlbab 4 lembar</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>Pas Foto
                                            3X4, Hitam putih 4 lembar</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>FC NISN
                                            (Nomor Induk Siswa Nasional) 3 lembar</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>FC KK
                                            (Kartu keluarga) 3 lembar</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>FC Akta
                                            Kelahiran 3 lembar</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1"><i class="fa fa-arrow-right text-success me-2"></i>FC KIP
                                            bagi yang memiliki 1 lembar</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer wow fadeIn mt-5 pt-5" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="mb-3 text-white">Quick Link</h4>
                    <a class="btn btn-link" href="">About</a>
                    <a class="btn btn-link" href="">Program</a>
                    <a class="btn btn-link" href="">Ekstra</a>
                    <a class="btn btn-link" href="">PMB</a>
                    <a class="btn btn-link" href="">FAQs & Help</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="mb-3 text-white">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Pondok Pesantren Fathul
                        Hidayah Jl.
                        Imam Bonjol
                        RT.001 RW.001 Ds. Pangean Kec. Maduran Kab. Lamongan Jawa Timur</i></p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>mafathulhidayah.sch.id</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <iframe class="position-relative w-100 h-100 rounded"
                        src="https://maps.app.goo.gl/xcMgR8FriD2EWcBj6" frameborder="0"
                        style="min-height: 100px; border: 0" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
                <div class="col-lg-3 col-md-6" data-wow-delay="0.5s">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name"
                                        placeholder="Your Name" />
                                    <label for="name" class="text-secondary">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email"
                                        placeholder="Your Email" />
                                    <label for="email" class="text-secondary">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject"
                                        placeholder="Subject" />
                                    <label for="subject" class="text-secondary">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" id="message" style="height: 150px"></textarea>
                                    <label for="message" class="text-secondary">Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-secondary w-100 py-3" type="submit">
                                    Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-secondary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('elearning/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('elearning/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('elearning/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('elearning/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('elearning/js/main.js') }}"></script>
</body>

</html>
