  <!-- 1. DASHBOARD -->
        <div id="dashboard" class="view-section active space-y-8">
                    <div class="flex flex-col md:flex-row justify-between items-end gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">Dashboard Overview</h1>
                            <p class="text-slate-500 mt-1">Ringkasan aktivitas kunjungan</p>
                        </div>
                        <div class="flex items-center gap-2">
                             <label class="text-sm font-medium text-slate-500">Tanggal:</label>
                             <input type="date" id="dashboardDate" onchange="updateDashboardDate(this.value)" class="text-sm font-medium bg-white px-3 py-2 rounded-lg border border-slate-200 text-slate-800 shadow-sm outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="statsContainer">
                        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-start mb-4"><div class="p-3 bg-blue-50 text-blue-600 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-colors"><i data-lucide="users" class="w-6 h-6"></i></div>
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-lg">21-05-2002</span></div>
                    <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Total Kunjungan</h3><p class="text-3xl font-bold text-slate-800 mt-1">5</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="flex justify-between items-start mb-4"><div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition-colors"><i data-lucide="user-check" class="w-6 h-6"></i></div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">Active</span></div>
                        <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Sedang Berkunjung</h3><p class="text-3xl font-bold text-slate-800 mt-1">3</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="flex justify-between items-start mb-4"><div class="p-3 bg-amber-50 text-amber-600 rounded-xl group-hover:bg-amber-500 group-hover:text-white transition-colors"><i data-lucide="clock" class="w-6 h-6"></i></div>
                        <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">Pending</span></div>
                        <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Menunggu Respon</h3><p class="text-3xl font-bold text-slate-800 mt-1">1</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="flex justify-between items-start mb-4"><div class="p-3 bg-rose-50 text-rose-600 rounded-xl group-hover:bg-rose-600 group-hover:text-white transition-colors"><i data-lucide="slash" class="w-6 h-6"></i></div></div>
                        <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Ditolak / Batal</h3><p class="text-3xl font-bold text-slate-800 mt-1">2</p>
                    </div>
                 </div>

                    <!-- Charts & Activity -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="font-bold text-slate-800 text-lg">Trafik Kunjungan (7 Hari)</h3>
                                <button class="text-sm text-blue-600 hover:bg-blue-50 px-3 py-1 rounded-lg transition-colors">Lihat Detail</button>
                            </div>
                            <div class="flex items-end justify-between h-72 gap-4 px-2" id="chartContainer">
                                <!-- Populated by JS -->
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col h-full">
                            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                                <h3 class="font-bold text-slate-800 text-lg">Aktivitas Terkini</h3>
                                <span class="text-xs bg-blue-50 text-blue-600 px-2 py-1 rounded-full font-bold">Live</span>
                            </div>
                            <div class="flex-1 overflow-y-auto p-2 max-h-[350px]" id="recentActivity">
                                <!-- Populated by JS -->
                            </div>
                        </div>
                    </div>
                </div> 