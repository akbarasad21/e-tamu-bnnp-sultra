<aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-30 w-72 bg-white border-r border-slate-200 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col shadow-2xl lg:shadow-none">
    <div class="h-20 flex items-center px-8 border-b border-slate-100">
        <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center text-white mr-3 shadow-lg shadow-blue-200">
            <i data-lucide="shield-check" class="w-5 h-5"></i>
        </div>
        <span class="text-xl font-bold text-slate-800 tracking-tight">E-Tamu <span class="text-blue-600">BNNP</span></span>
    </div>

    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5">
        <button onclick="switchTab('dashboard')" id="nav-dashboard" class="nav-item w-full flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-slate-500 hover:bg-slate-50 hover:text-slate-900 transition-all group">
            <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 group-hover:text-blue-600 transition-colors"></i> Dashboard
        </button>
        <button onclick="switchTab('guests')" id="nav-guests" class="nav-item w-full flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-slate-500 hover:bg-slate-50 hover:text-slate-900 transition-all group">
            <i data-lucide="users" class="w-5 h-5 mr-3 group-hover:text-blue-600 transition-colors"></i> Data Tamu
        </button>
        <button onclick="switchTab('visits')" id="nav-visits" class="nav-item w-full flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-slate-500 hover:bg-slate-50 hover:text-slate-900 transition-all group">
            <i data-lucide="clipboard-list" class="w-5 h-5 mr-3 group-hover:text-blue-600 transition-colors"></i> Kunjungan
        </button>
        <button onclick="switchTab('units')" id="nav-units" class="nav-item w-full flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-slate-500 hover:bg-slate-50 hover:text-slate-900 transition-all group">
            <i data-lucide="building-2" class="w-5 h-5 mr-3 group-hover:text-blue-600 transition-colors"></i> Unit & Tujuan
        </button>
        <button onclick="switchTab('reports')" id="nav-reports" class="nav-item w-full flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-slate-500 hover:bg-slate-50 hover:text-slate-900 transition-all group">
            <i data-lucide="file-bar-chart" class="w-5 h-5 mr-3 group-hover:text-blue-600 transition-colors"></i> Laporan
        </button>
        
        <div class="pt-4 mt-4 border-t border-slate-100">
            <button onclick="openScanModal()" class="w-full flex items-center justify-center px-4 py-3.5 text-sm font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 hover:shadow-blue-300">
                <i data-lucide="scan-line" class="w-5 h-5 mr-2"></i> Scan QR Code
            </button>
        </div>
    </nav>

    <div class="p-4 border-t border-slate-100">
        <button onclick="logoutPrompt()" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-xl text-red-500 hover:bg-red-50 hover:text-red-600 transition-colors">
            <i data-lucide="log-out" class="w-5 h-5 mr-3"></i> Keluar
        </button>
    </div>
</aside>