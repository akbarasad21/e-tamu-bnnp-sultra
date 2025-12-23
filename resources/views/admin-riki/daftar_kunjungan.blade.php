<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tamu Admin Pro - Dashboard Lengkap</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons: Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @include('partials.admin.style')
    
<link rel="stylesheet" href="/index.css">
</head>
<body class="antialiased overflow selection:bg-blue-100 selection:text-blue-700">

  <!-- MAIN APP WRAPPER -->
    <div id="app" class="flex h-screen overflow transition-opacity duration-500">
        
        <!-- SIDEBAR -->
        @include('partials.admin.sidebar')
        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col min-w-0 bg-slate-50/50">
            <!-- Header -->
            @include('partials.admin.header')

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-auto p-6 lg:p-10 relative scroll-smooth">
                  <x-slot name="title">Dashboard – E-Tamu BNNP</x-slot>
    <section class="section">
        <div id="guests" class="view-section space-y-6">
            <div class="flex justify-between items-center bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Data Tamu</h1>
                    <p class="text-sm text-slate-500">Database pengunjung terdaftar</p>
                </div>
                <button onclick="openModal('guestModal')" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 flex items-center gap-2 shadow-lg shadow-blue-200 transition-all active:scale-95 font-medium">
                    <i data-lucide="plus" class="w-5 h-5"></i> Tambah Tamu
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow">
                <div class="p-5 border-b border-slate-100 flex gap-4 bg-slate-50/50">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input type="text" id="guestSearchInput" oninput="renderGuests(this.value)" placeholder="Filter berdasarkan nama, instansi, atau email..." class="input-bright w-full pl-10 pr-4 py-2.5 rounded-xl text-sm">
                    </div>
                    <!-- Filter Dropdown -->
                    <div class="relative group">
                        <button class="px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium flex items-center gap-2 h-full">
                            <i data-lucide="filter" class="w-4 h-4"></i> Filter
                        </button>
                        <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 z-10 p-2">
                            <div class="text-xs font-bold text-slate-400 uppercase px-2 py-1">By Instansi</div>
                            <div id="guestFilterOptions" class="space-y-1">
                                <!-- Populated via JS -->
                            </div>
                            <div class="border-t border-slate-100 mt-2 pt-2">
                                <button onclick="renderGuests()" class="w-full text-left px-2 py-1 text-sm text-red-500 hover:bg-red-50 rounded-lg">Reset Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold tracking-wider">
                            <tr>
                                <th class="px-3 py-4">Tamu</th>
                                <th class="px-3 py-4">Instansi</th>
                                <th class="px-3 py-4">Jumlah Tamu</th>
                                <th class="px-3 py-4">Kontak</th>
                                <th class="px-3 py-4">Tanggal Kunjungan</th>
                                <th class="px-3 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="guestTableBody" class="divide-y divide-slate-100 text-sm"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
            </div>

        </main>

              
    </div>


    <!-- Toast Container -->
    <div id="toastContainer" class="fixed bottom-6 right-6 z-[60] flex flex-col gap-3 pointer-events-none"></div>

    <script type="module" src="/index.tsx"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>


</body>
</html>