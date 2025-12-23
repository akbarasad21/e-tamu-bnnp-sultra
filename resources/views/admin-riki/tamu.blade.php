<x-app-layout>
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

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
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
</x-app-layout>
