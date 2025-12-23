<x-app-layout>
    <x-slot name="title">Dashboard – E-Tamu BNNP</x-slot>
    <section class="section">
        <div id="units" class="view-section space-y-6">
            <div class="flex justify-between items-center mb-2">
                <h1 class="text-2xl font-bold text-slate-800">Unit & Divisi Tujuan</h1>
                <button onclick="openModal('unitModal')" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-blue-700 shadow-lg shadow-blue-200 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Divisi
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="unitsGrid"></div>
        </div>
    </section>
</x-app-layout>
