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
<body class="antialiased overflow-hidden selection:bg-blue-100 selection:text-blue-700">


    <!-- MAIN APP WRAPPER -->
    <div id="app" class="flex h-screen overflow-hidden hidden transition-opacity duration-500 opacity-0">
        
        <!-- SIDEBAR -->
        @include('partials.admin.sidebar')
        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col min-w-0 bg-slate-50/50">
            <!-- Header -->
            @include('partials.admin.header')

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-auto p-6 lg:p-10 relative scroll-smooth">
                {{ $slot }}

                <!-- 4. UNITS -->
                


                <!-- 6. REPORTS -->
                

            </div>
        </main>
    </div>

    <!-- MODALS -->
    
    <!-- Guest Modal -->
    <div id="guestModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4">
        <div class="bg-white rounded-2xl w-full max-w-lg p-8 shadow-2xl transform transition-all scale-100 border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                 <h3 class="text-xl font-bold text-slate-800">Form Data Tamu</h3>
                 <button onclick="closeModal('guestModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <form id="guestForm" onsubmit="saveGuest(event)" class="space-y-5">
                <input type="hidden" id="guestId">
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Nama Lengkap</label>
                        <input required id="guestName" type="text" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="Nama tamu">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">NIK / Identitas</label>
                        <input required id="guestNik" type="text" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="No. KTP/SIM">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Instansi / Perusahaan</label>
                    <div class="relative">
                        <i data-lucide="building" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input required id="guestCompany" type="text" class="input-bright w-full pl-10 pr-4 py-2.5 rounded-xl" placeholder="Nama Instansi">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5">
                     <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Email</label>
                        <input id="guestEmail" type="email" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="email@contoh.com">
                     </div>
                     <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">No HP / WA</label>
                        <input required id="guestPhone" type="text" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="08...">
                     </div>
                </div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal('guestModal')" class="px-5 py-2.5 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-200 transition-all active:scale-95">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Unit Modal -->
    <div id="unitModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-8 shadow-2xl transform transition-all scale-100 border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                 <h3 class="text-xl font-bold text-slate-800">Kelola Divisi</h3>
                 <button onclick="closeModal('unitModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <form id="unitForm" onsubmit="saveUnit(event)" class="space-y-5">
                <input type="hidden" id="unitOriginalCode"> <!-- Key to find edit -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Nama Divisi</label>
                    <input required id="unitName" type="text" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="Ex: IT Development">
                </div>
                <div class="grid grid-cols-2 gap-4">
                     <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kode</label>
                        <input required id="unitCode" type="text" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="Ex: IT">
                     </div>
                     <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Warna</label>
                        <select id="unitColor" class="input-bright w-full px-4 py-2.5 rounded-xl bg-white">
                            <option value="bg-blue-600">Biru</option>
                            <option value="bg-emerald-500">Hijau</option>
                            <option value="bg-pink-500">Pink</option>
                            <option value="bg-orange-500">Orange</option>
                            <option value="bg-purple-600">Ungu</option>
                            <option value="bg-slate-600">Abu-abu</option>
                        </select>
                     </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kepala Divisi</label>
                    <input required id="unitHead" type="text" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="Nama Kepala">
                </div>
                
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal('unitModal')" class="px-5 py-2.5 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-200 transition-all active:scale-95">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Visit Modal (Manual Entry) -->
    <div id="visitModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4">
        <div class="bg-white rounded-2xl w-full max-w-lg p-8 shadow-2xl transform transition-all scale-100 border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                 <h3 class="text-xl font-bold text-slate-800">Registrasi Kunjungan</h3>
                 <button onclick="closeModal('visitModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <form id="visitForm" onsubmit="saveVisit(event)" class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Pilih Tamu</label>
                    <select id="visitGuestSelect" required class="input-bright w-full px-4 py-2.5 rounded-xl appearance-none bg-white">
                        <option value="">-- Pilih Tamu Terdaftar --</option>
                        <!-- Populated by JS -->
                    </select>
                    <p class="text-xs text-blue-600 mt-1 cursor-pointer hover:underline" onclick="closeModal('visitModal'); openModal('guestModal')">+ Tambah tamu baru jika belum ada</p>
                </div>
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Bertemu Dengan</label>
                        <input required id="visitHost" type="text" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="Nama Pegawai">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Divisi Tujuan</label>
                        <select id="visitDept" required class="input-bright w-full px-4 py-2.5 rounded-xl bg-white">
                            <!-- Populated by JS (Units) -->
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Keperluan</label>
                    <textarea id="visitPurpose" rows="2" class="input-bright w-full px-4 py-2.5 rounded-xl" placeholder="Contoh: Meeting Proyek, Mengantar Paket..."></textarea>
                </div>
                
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal('visitModal')" class="px-5 py-2.5 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 font-medium shadow-lg shadow-emerald-200 transition-all active:scale-95">Check-in Tamu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Generic Delete Modal -->
    <div id="deleteModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4">
        <div class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-2xl transform transition-all scale-100 border border-slate-100 text-center">
            <div class="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">Hapus Data?</h3>
            <p class="text-sm text-slate-500 mb-6">Tindakan ini tidak dapat dibatalkan. Data yang dihapus akan hilang permanen.</p>
            <div class="flex gap-3 justify-center">
                <button onclick="closeModal('deleteModal')" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 font-medium">Batal</button>
                <button id="confirmDeleteBtn" class="px-5 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium shadow-lg shadow-red-200">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Calendar Modal -->
    <div id="calendarModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4">
        <div class="bg-white rounded-2xl w-full max-w-3xl p-8 shadow-2xl transform transition-all scale-100 border border-slate-100">
             <div class="flex justify-between items-center mb-6">
                 <div class="flex items-center gap-4">
                    <h3 class="text-xl font-bold text-slate-800" id="calendarTitle">Kalender Kunjungan</h3>
                    <div class="flex bg-slate-100 rounded-lg p-1">
                        <button onclick="changeMonth(-1)" class="p-1 hover:bg-white rounded shadow-sm transition-all"><i data-lucide="chevron-left" class="w-4 h-4 text-slate-600"></i></button>
                        <button onclick="changeMonth(1)" class="p-1 hover:bg-white rounded shadow-sm transition-all"><i data-lucide="chevron-right" class="w-4 h-4 text-slate-600"></i></button>
                    </div>
                 </div>
                 <button onclick="closeModal('calendarModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <div class="grid grid-cols-7 gap-2 mb-2 text-center text-sm font-bold text-slate-500 uppercase tracking-wide">
                <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
            </div>
            <div class="grid grid-cols-7 gap-2 h-96" id="calendarGrid">
                <!-- Generated by JS -->
            </div>
        </div>
    </div>

    <!-- Visit Detail Modal -->
    <div id="detailModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4">
         <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-100 border border-slate-100 relative">
            <button onclick="closeModal('detailModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-6 h-6"></i></button>
            <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Detail Jadwal Kunjungan</h3>
            <div id="detailContent" class="space-y-4">
                <!-- Content by JS -->
            </div>
         </div>
    </div>

    <!-- QR Scan Modal -->
    <div id="scanModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-slate-900/90 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl w-full max-w-sm p-8 shadow-2xl text-center relative overflow-hidden">
            <button onclick="closeModal('scanModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 transition-colors"><i data-lucide="x" class="w-5 h-5"></i></button>
            <h3 class="text-xl font-bold mb-2 text-slate-800">Scan QR Code</h3>
            <p class="text-sm text-slate-500 mb-8">Posisikan kode QR tamu di dalam bingkai</p>
            
            <div class="w-64 h-64 bg-slate-900 mx-auto rounded-2xl relative overflow-hidden mb-8 shadow-inner ring-4 ring-slate-100">
                <div class="absolute inset-0 border-[3px] border-blue-500/30 rounded-2xl m-4"></div>
                <div class="absolute inset-4 border-[3px] border-blue-500 rounded-xl opacity-50"></div>
                <!-- Scanning Line -->
                <div class="absolute top-0 left-0 w-full h-1/2 bg-gradient-to-b from-blue-500/0 to-blue-500/20 scan-line z-10"></div>
                <div class="absolute bottom-0 h-0.5 w-full bg-blue-400 shadow-[0_0_15px_rgba(59,130,246,1)] scan-line-bar"></div>
                
                <!-- Simulated Camera Feed -->
                <div class="w-full h-full flex items-center justify-center bg-slate-800 text-slate-600">
                    <div class="text-center">
                        <i data-lucide="camera" class="w-12 h-12 mx-auto mb-2 opacity-20"></i>
                        <span class="text-xs opacity-40">Camera Feed Active</span>
                    </div>
                </div>
            </div>

            <button onclick="simulateScanSuccess()" class="w-full bg-blue-600 text-white py-3.5 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 active:scale-95">Simulasi Scan Berhasil</button>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed bottom-6 right-6 z-[60] flex flex-col gap-3 pointer-events-none"></div>

    <!-- JAVASCRIPT LOGIC -->
    
    <script type="module" src="/index.tsx"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>


</body>
</html>

