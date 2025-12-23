<x-app-layout>
    <x-slot name="title">Dashboard – E-Tamu BNNP</x-slot>
    <section class="section">
        <div id="dashboard" class="view-section active space-y-8">
            <div class="flex flex-col md:flex-row justify-between items-end gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Dashboard Overview</h1>
                    <p class="text-slate-500 mt-1">Ringkasan aktivitas kunjungan</p>
                </div>
                <div class="flex items-center gap-2">
                        <label class="text-sm font-medium text-slate-500">Tanggal:</label>
                        <input type="date" id="dashboardDate"  class="text-sm font-medium bg-white px-3 py-2 rounded-lg border border-slate-200 text-slate-800 shadow-sm outline-none focus:ring-2 focus:ring-blue-100">
                </div>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="statsContainer">
                <!-- Populated by JS -->
            </div>

            <!-- Charts & Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-slate-800 text-lg">Trafik Kunjungan (7 Hari)</h3>
                        <button class="text-sm text-blue-600 hover:bg-blue-50 px-3 py-1 rounded-lg transition-colors">Lihat Detail</button>
                    </div>
                    <div class="flex items-end justify-between h-72 gap-4 px-2" id="chartContainer">
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col h-full">
                    <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 text-lg">Aktivitas Terkini</h3>
                        <span class="text-xs bg-blue-50 text-blue-600 px-2 py-1 rounded-full font-bold">Live</span>
                    </div>
                    <div class="flex-1 overflow-y-auto p-2 max-h-[350px]" id="recentActivity">
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
