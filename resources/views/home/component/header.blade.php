
  <header id="header" class="header d-flex align-items-center fixed-top">
      <div class="container-fluid container-xl position-relative d-flex align-items-center">
          <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto">
              <img src="home-assets/img/Logo_bnn.png" alt="Logo BNN" class="me-2" style="height:40px; width:auto;">
              <h1 class="sitename mb-0">E-Tamu BNNP Sultra</h1>
          </a>

          <nav id="navmenu" class="navmenu">
              <ul>
                  <li><a href="#hero" class="active">Home</a></li>
                  <li><a href="#about">Tentang</a></li>
                  <li><a href="#services">Panduan</a></li>
                  {{-- <li><a href="#footer">Kontak</a></li> --}}
              </ul>
              <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
          </nav>

          <a class="cta-btn px-3 px-sm-4" href="{{ route('login') }}">Login</a>

      </div>
  </header>