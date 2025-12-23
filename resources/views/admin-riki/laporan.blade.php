<x-app-layout>
    <x-slot name="title">Dashboard – E-Tamu BNNP</x-slot>
    <section class="section">
       <div id="reports" class="view-section space-y-6">
            <div class="flex justify-between items-center bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
                <div>
                        <h1 class="text-2xl font-bold text-slate-800">Laporan & Statistik</h1>
                        <p class="text-sm text-slate-500">Unduh data untuk keperluan audit</p>
                </div>
                <button onclick="exportToCSV()" class="flex items-center gap-2 bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 shadow-lg shadow-green-200 font-medium transition-all active:scale-95">
                    <i data-lucide="download" class="w-5 h-5"></i> Export CSV
                </button>
            </div>
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 text-lg">Statistik Bulanan Tahun Ini</h3>
                <div class="space-y-5" id="monthlyReport"></div>
            </div>
        </div>
    </section>
</x-app-layout>
