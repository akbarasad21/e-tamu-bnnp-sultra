@extends('home.layout.home')
@section('title', 'Dashboard | E-Tamu BNNP Sulawesi Tenggara')
@section('main-content')
    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background">

            <img src="home-assets/img/Home.jpg" alt="" data-aos="fade-in">

            <div class="container d-flex flex-column align-items-start">
                <h2 data-aos="fade-up" data-aos-delay="100">SELAMAT DATANG DI SISTEM E-TAMU</h2>
                <h2 data-aos="fade-up" data-aos-delay="100">BNN PROVINSI SULAWESI TENGGARA</h2>
                <p data-aos="fade-up" data-aos-delay="200">Buku Tamu Digital untuk Pencatatan Kunjungan dan Janji Temu.</p>
                <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"
                        class="btn-get-started d-flex align-items-center"><i class="bi bi-pencil-square me-2"></i><span> ISI
                            BUKU TAMU</span></a>
                </div>
            </div>

        </section><!-- /Hero Section -->


        <!-- Stats Section -->
        <section id="stats" class="stats section light-background">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 justify-content-md-center">

                    <!-- Total Pengunjung -->
                    <div class="col-lg-4 col-md-6">
                        <div class="stats-item d-flex align-items-center w-100 h-100">
                            <i class="bi bi-people color-blue flex-shrink-0"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $totalPengunjung }}" data-purecounter-duration="1"
                                    class="purecounter"></span>
                                <p>Total Pengunjung</p>
                            </div>
                        </div>
                    </div><!-- End Stats Item -->

                    <!-- Kunjungan Bulan Ini -->
                    <div class="col-lg-4 col-md-6">
                        <div class="stats-item d-flex align-items-center w-100 h-100">
                            <i class="bi bi-calendar-check color-green flex-shrink-0"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $kunjunganBulanIni }}" data-purecounter-duration="1"
                                    class="purecounter"></span>
                                <p>Kunjungan Bulan Ini</p>
                            </div>
                        </div>
                    </div><!-- End Stats Item -->

                    <!-- Data Kunjungan Tercatat -->
                    <div class="col-lg-4 col-md-6">
                        <div class="stats-item d-flex align-items-center w-100 h-100">
                            <i class="bi bi-clipboard-data color-orange flex-shrink-0"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $totalKunjungan }}" data-purecounter-duration="1"
                                    class="purecounter"></span>
                                <p>Data Kunjungan Tercatat</p>
                            </div>
                        </div>
                    </div><!-- End Stats Item -->

                </div>

            </div>

        </section><!-- /Stats Section -->


        <!-- about Section -->
        <section id="about" class="about section ">
            <div class="container">
                <div class="tab-content" data-aos="fade-up" data-aos-delay="200">
                    <div class="tab-pane fade active show" id="features-tab-1">
                        <div class="row">
                            <div class="col-lg-6 order-2 order-lg-1 mt-5 mt-lg-0 px-5 py-5">
                                <h2 class="fw-bold">TENTANG E-TAMU</h2>
                                {{-- <p class="fst-italic">
                 ETAMU adalah alat bantu untuk mengetahui seberapa banyak pengunjung datang ke Biro Pengadaan Barang dan Jasa (BPBJ) Setda Provinsi Kalimantan Selatan. Dengan aplikasi ini Kami bisa mendapatkan feedback dari tamu mengenai layanan yang diberikan. Juga sebagai tolak ukur kepuasan tamu (pengunjung) terhadap layanan yang telah Kami berikan
                </p> --}}
                                <p class="fw-light fs-5 mt-3 lh-lg" style="text-align: justify;">
                                    E-Tamu adalah sistem pencatatan tamu digital yang digunakan untuk mempermudah pendataan
                                    dan pemantauan pengunjung di Badan Narkotika Nasional Provinsi (BNNP) Sulawesi Tenggara.
                                    Sistem ini membantu meningkatkan ketertiban administrasi, keamanan, serta kualitas
                                    pelayanan kunjungan.
                                </p>
                                <p class="fw-light fs-5 mt-3 lh-lg" style="text-align: justify;">
                                    Melalui E-Tamu, BNNP Sulawesi Tenggara dapat meningkatkan efektivitas pelayanan,
                                    keamanan, serta ketertiban administrasi kunjungan.
                                </p>
                            </div>
                            <div class="col-lg-6 order-1 order-lg-2 text-center">
                                <img src="home-assets/img/working-1.jpg" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div><!-- End Tab Content Item -->
                </div>
            </div>
        </section><!-- /about Section -->

        <!-- panduan Section -->
        <section id="services" class="services section light-background">
            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Panduan</h2>
                <p>TATA CARA PENGISIAN<br></p>
            </div>

            <!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-5 justify-content-md-center">

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                        <div class="service-item">
                            <div class="img">
                                {{-- <img src="home-assets/img/services-1.jpg" class="img-fluid" alt="Pengisian Data Pengunjung"> --}}
                                <img src="{{ asset('home-assets/img/form.svg') }}" class="img-fluid"
                                    alt="Pengisian Data Pengunjung">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="bi bi-person-lines-fill"></i>
                                </div>
                                <a href="#" class="stretched-link">
                                    <h3>Isi Data Pengunjung</h3>
                                </a>
                                <p>
                                    Pengunjung mengisi data diri secara lengkap dan benar sebagai bagian dari proses
                                    registrasi kunjungan di BNNP Sulawesi Tenggara.
                                </p>
                            </div>
                        </div>
                    </div><!-- End panduan Item -->

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                        <div class="service-item">
                            <div class="img">
                                {{-- <img src="home-assets/img/services-3.jpg" class="img-fluid" alt="Keperluan Kunjungan"> --}}
                                <img src="{{ asset('home-assets/img/doku.svg') }}" class="img-fluid"
                                    alt="Keperluan Kunjungan">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="bi bi-clipboard-check-fill"></i>
                                </div>
                                <a href="#" class="stretched-link">
                                    <h3>Keperluan Kunjungan</h3>
                                </a>
                                <p>
                                    Pengunjung menyampaikan tujuan dan keperluan kunjungan untuk memudahkan proses pelayanan
                                    dan pencatatan tamu.
                                </p>
                            </div>
                        </div>
                    </div><!-- End panduan Item -->

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                        <div class="service-item">
                            <div class="img">
                                {{-- <img src="home-assets/img/services-2.jpg" class="img-fluid" alt="Pengambilan Swafoto"> --}}
                                <img src="{{ asset('home-assets/img/swafoto.svg') }}" class="img-fluid"
                                    alt="Pengambilan Swafoto">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                                <a href="#" class="stretched-link">
                                    <h3>Ambil Swafoto</h3>
                                </a>
                                <p>
                                    Pengunjung melakukan pengambilan foto sebagai bukti kehadiran dan identitas selama
                                    berada di lingkungan BNNP Sulawesi Tenggara.
                                </p>
                            </div>
                        </div>
                    </div><!-- End panduan Item -->
                </div>

            </div>
        </section>
        <!-- /panduan Section -->

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title fw-medium px-3">Formulir Tamu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="container">
                            <div class="row">
                                @include('home.component.modal')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
