@extends('admin.layout.admin')

@section('main-content')
 <!-- MAIN APP WRAPPER -->
    <div id="app" class="flex h-screen overflow transition-opacity duration-500 ">
        
        <!-- SIDEBAR -->
        @include('partials.admin.sidebar')
        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col min-w-0 bg-slate-50/50">
            <!-- Header -->
            <header class="h-20 bg-white border-b border-slate-200 sticky top-0 z-10 flex items-center justify-between px-6 lg:px-10 shadow-sm/50">
                <div class="flex items-center flex-1 gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 text-slate-500 hover:text-slate-700 rounded-lg hover:bg-slate-100">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    
                    <div class="relative w-full max-w-lg hidden md:block group">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors"><i data-lucide="search" class="w-5 h-5"></i></span>
                        <input type="text" id="globalSearch" oninput="handleGlobalSearch(this.value)" placeholder="Cari nama tamu, ID kunjungan, atau divisi..." class="w-full pl-11 pr-4 py-2.5 input-bright rounded-xl text-sm bg-white ring-1 ring-slate-200">
                    </div>
                </div>

                <div class="flex items-center space-x-6 relative">
                    <!-- Notifications -->
                    <div class="relative">
                        <button onclick="toggleNotifications()" id="notifBtn" class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            <span class="absolute top-1.5 right-2 w-2.5 h-2.5 bg-red-500 rounded-full ring-2 ring-white animate-pulse"></span>
                        </button>
                        
                        <!-- Notification Dropdown -->
                        <div id="notifDropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 z-50 overflow-hidden transform origin-top-right transition-all">
                            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                                <h4 class="font-bold text-slate-800 text-sm">Notifikasi</h4>
                                <span class="text-xs text-blue-600 cursor-pointer hover:underline">Tandai dibaca</span>
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                <div class="p-4 border-b border-slate-50 hover:bg-slate-50 cursor-pointer flex gap-3">
                                    <div class="w-2 h-2 rounded-full bg-blue-500 mt-1.5"></div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">Tamu Baru Terdaftar</p>
                                        <p class="text-xs text-slate-500 mt-0.5">Budi Santoso telah melakukan check-in di Lobby.</p>
                                        <p class="text-[10px] text-slate-400 mt-1">2 menit lalu</p>
                                    </div>
                                </div>
                                <div class="p-4 border-b border-slate-50 hover:bg-slate-50 cursor-pointer flex gap-3">
                                    <div class="w-2 h-2 rounded-full bg-amber-500 mt-1.5"></div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">Permintaan Persetujuan</p>
                                        <p class="text-xs text-slate-500 mt-0.5">Siti Aminah ingin bertemu HRD.</p>
                                        <p class="text-[10px] text-slate-400 mt-1">10 menit lalu</p>
                                    </div>
                                </div>
                                <div class="p-4 hover:bg-slate-50 cursor-pointer flex gap-3">
                                    <div class="w-2 h-2 rounded-full bg-slate-300 mt-1.5"></div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">Laporan Harian Siap</p>
                                        <p class="text-xs text-slate-500 mt-0.5">Laporan kunjungan kemarin telah digenerate.</p>
                                        <p class="text-[10px] text-slate-400 mt-1">1 jam lalu</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 bg-slate-50 text-center border-t border-slate-100">
                                <button class="text-xs font-bold text-blue-600 hover:text-blue-700">Lihat Semua</button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 border-l border-slate-200 pl-6">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-bold text-slate-800">Admin Petugas</p>
                            <p class="text-xs text-slate-500 font-medium">Lobby Utama</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-md cursor-pointer hover:ring-4 hover:ring-blue-100 transition-all">A</div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-auto p-6 lg:p-10 relative scroll-smooth">
            
            @include('admin.section.dashboard')
            @include('admin.section.data_tamu')
            @include('admin.section.data_unit')

            </div>
        </main>
    </div>
@endsection
