   <div id="sidebar" class="active">
       <div class="sidebar-wrapper active d-flex flex-column">
           <div class="sidebar-header">
               <div class="d-flex justify-content-between">
                   <div class="logo text-center">
                       <a href="{{ url('/') }}">
                           <img src="home-assets/img/Logo_bnn.png" alt="Logo BNN">
                       </a>
                       <div class="sitename">
                           <span class="title">E-TAMU</span>
                           <span class="subtitle">BNNP Sulawesi Tenggara</span>
                       </div>
                   </div>

                   <div class="toggler">
                       <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                   </div>
               </div>
           </div>
           <div class="sidebar-menu d-flex flex-column flex-grow-1">
               <ul class="menu">
                   <li class="sidebar-title">Menu</li>

                   <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }}">
                       <a href="/dashboard" class="sidebar-link">
                           <i class="bi bi-grid-fill"></i>
                           <span>Dashboard</span>
                       </a>
                   </li>

                   <li class="sidebar-item {{ request()->routeIs('data.tamu') ? 'active' : '' }}">
                       <a href="{{ route('data.tamu') }}" class="sidebar-link">
                           <i class="bi bi-people fs-5"></i>
                           <span>Data Tamu</span>
                       </a>
                   </li>


                   <li class="sidebar-item {{ request()->routeIs('data.unit') ? 'active' : '' }}">
                       <a href="{{ route('data.unit') }}" class="sidebar-link">
                           <i class="bi bi-building fs-5"></i>
                           <span>Data Unit</span>
                       </a>
                   </li>
               </ul>

               <!-- 🔥 LOGOUT PALING BAWAH -->
               <div class="mt-auto" style="padding: 10px 36px">
                   <form method="POST" action="{{ route('logout') }}">
                       @csrf
                       <button type="submit" class="sidebar-link logout-link p">
                           <i class="bi bi-box-arrow-right"></i>
                           <span>Logout</span>
                       </button>
                   </form>
               </div>

           </div>
           <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
       </div>
   </div>

   <style>
       .sidebar-header {
           padding-top: 20px;
           padding-bottom: 10px;
           position: relative;
       }

       .sidebar-header .logo {
           display: flex;
           flex-direction: column;
           align-items: center;
           gap: 10px;
       }

       .sidebar-header .d-flex {
           flex-direction: column;
           align-items: center;
       }

       .sidebar-header .toggler {
           position: absolute;
           top: 16px;
           right: 16px;
       }

       /* LOGO */
       .sidebar-header .logo img {
           height: 75px;
           /* ⬅️ diperbesar */
           width: auto;
           filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.35));
       }

       /* NAMA */
       .sidebar-header .sitename {
           text-align: center;
           line-height: 1.25;
       }

       .sidebar-header .sitename .title {
           display: block;
           font-size: 16px;
           /* ⬅️ naik */
           font-weight: 700;
           letter-spacing: .8px;
       }

       .sidebar-header .sitename .subtitle {
           display: block;
           font-size: 12.5px;
           /* ⬅️ naik */
           font-weight: 500;
           opacity: .75;
       }

       /* LOGOUT AREA */
       .sidebar-logout {
           padding: 15px;
           margin-top: auto;
       }

       /* SIDEBAR FLEX */
       .sidebar-wrapper {
           height: 100vh;
       }

       /* LOGOUT BUTTON STYLE */
       .logout-link {
           width: 100%;
           border: none;
           background: rgba(220, 53, 69, 0.12);
           color: #dc3545 !important;
           border-radius: 10px;
           font-weight: 600;
           transition: all .25s ease;
           display: flex;
           align-items: center;
           gap: 12px;
           padding: 10px 14px;
       }

       .logout-link i {
           font-size: 18px;
       }

       /* HOVER */
       .logout-link:hover {
           background: #dc3545;
           color: #fff !important;
           box-shadow: 0 6px 18px rgba(220, 53, 69, 0.35);
           transform: translateY(-1px);
       }
   </style>
