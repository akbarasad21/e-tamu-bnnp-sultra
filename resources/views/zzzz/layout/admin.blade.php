<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tamu Admin Pro - Dashboard Lengkap</title>




    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    

    <!-- from node_modules -->
<script src="node_modules/@material-tailwind/html/scripts/collapse.js"></script>
 
<!-- from cdn -->
<script src="https://unpkg.com/@material-tailwind/html@latest/scripts/collapse.js"></script>


   
   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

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

    @yield('main-content')

    @include('admin.components.modal')
    <!-- JAVASCRIPT LOGIC -->
    <script>
        // --- DATA STATE ---
        const state = {
            isLoggedIn: false,
            currentView: 'dashboard',
            visitViewMode: 'list', // 'list' or 'kanban'
            filterDate: new Date().toISOString().split('T')[0],
            calendarCurrentDate: new Date(),
            deleteTarget: null, // { type: 'guest'|'unit', id: 1 }
            guests: [{
                    id: 1,
                    name: 'Budi Santoso',
                    nik: '320112345678',
                    company: 'PT Teknologi Maju',
                    email: 'budi@tech.com',
                    phone: '08123456789'
                },
                {
                    id: 2,
                    name: 'Siti Aminah',
                    nik: '320556789012',
                    company: 'CV Berkah Abadi',
                    email: 'siti@berkah.com',
                    phone: '08198765432'
                },
                {
                    id: 3,
                    name: 'John Doe',
                    nik: 'PASS-8899',
                    company: 'Global Corp',
                    email: 'john@global.com',
                    phone: '+15550199'
                },
                {
                    id: 4,
                    name: 'Rina Wati',
                    nik: '320123456789',
                    company: 'Freelance',
                    email: 'rina@mail.com',
                    phone: '08567891234'
                },
            ],
            visits: [{
                    id: 101,
                    guestId: 1,
                    guestName: 'Budi Santoso',
                    host: 'Dr. Hendra',
                    dept: 'IT Dev',
                    status: 'checked_in',
                    time: '09:00',
                    date: new Date().toISOString().split('T')[0],
                    purpose: 'Meeting Proyek'
                },
                {
                    id: 102,
                    guestId: 2,
                    guestName: 'Siti Aminah',
                    host: 'Ibu Ratna',
                    dept: 'HRD',
                    status: 'pending',
                    time: '10:30',
                    date: new Date().toISOString().split('T')[0],
                    purpose: 'Interview'
                },
                {
                    id: 103,
                    guestId: 3,
                    guestName: 'John Doe',
                    host: 'Direksi',
                    dept: 'Direksi',
                    status: 'completed',
                    time: '08:00',
                    date: '2023-10-28',
                    purpose: 'Partnership'
                },
                {
                    id: 104,
                    guestId: 1,
                    guestName: 'Budi Santoso',
                    host: 'Logistik',
                    dept: 'Gudang',
                    status: 'rejected',
                    time: '14:00',
                    date: '2023-10-29',
                    purpose: 'Pengiriman'
                },
            ],
            units: [{
                    name: 'Penanggulangan dan Penyuluhan Masyarakat',
                    code: 'P2M',
                    visits: 120,
                    head: 'Bia',
                    color: 'bg-blue-600'
                },
                {
                    name: 'Rehabilitasi',
                    code: 'R',
                    visits: 85,
                    head: 'Akbar',
                    color: 'bg-pink-500'
                },
                {
                    name: 'Berantas',
                    code: 'B',
                    visits: 60,
                    head: 'Dayat',
                    color: 'bg-emerald-500'
                },
                {
                    name: 'Umum',
                    code: 'U',
                    visits: 95,
                    head: 'Lisa',
                    color: 'bg-orange-500'
                },
                {
                    name: 'Intelijen',
                    code: 'I',
                    visits: 200,
                    head: 'Ricky',
                    color: 'bg-slate-600'
                },
                {
                    name: 'Masjid',
                    code: 'M',
                    visits: 45,
                    head: 'Ardi',
                    color: 'bg-purple-600'
                },
            ]
        };

        // --- AUTHENTICATION ---
        function handleLogin(e) {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            btn.innerHTML =
                '<i class="animate-spin inline-block w-4 h-4 mr-2 border-2 border-white border-t-transparent rounded-full"></i> Memproses...';
            btn.disabled = true;

            setTimeout(() => {
                state.isLoggedIn = true;
                const loginScreen = document.getElementById('loginScreen');
                const app = document.getElementById('app');

                loginScreen.classList.add('opacity-0', 'pointer-events-none', 'transition-opacity', 'duration-500');

                setTimeout(() => {
                    loginScreen.classList.add('hidden');
                    app.classList.remove('hidden');
                    void app.offsetWidth;
                    app.classList.remove('opacity-0');

                    document.getElementById('dashboardDate').value = state.filterDate; // Set default date
                    lucide.createIcons();
                    initApp();
                    showToast('Berhasil masuk! Selamat datang, Admin.', 'success');
                }, 500);
            }, 1000);
        }

        function logoutPrompt() {
            if (confirm('Apakah Anda yakin ingin keluar sesi?')) {
                showToast('Sedang keluar...', 'info');
                setTimeout(() => {
                    window.location.reload();
                }, 800);
            }
        }

        // --- NAVIGATION & VIEWS ---
        function initApp() {
            switchTab('dashboard');
            renderGuests();
            renderVisits();
            renderUnits();
            renderStats();
            renderSchedule();
            renderReports();
            populateUnitSelect();
            populateGuestFilter();
        }

        function switchTab(viewId) {
            state.currentView = viewId;
            document.querySelectorAll('.view-section').forEach(el => el.classList.remove('active'));
            const target = document.getElementById(viewId);
            target.classList.add('active');

            // Animation reset
            target.style.opacity = '0';
            target.style.transform = 'translateY(10px)';
            setTimeout(() => {
                target.style.opacity = '1';
                target.style.transform = 'translateY(0)';
            }, 50);

            // Update Sidebar UI
            document.querySelectorAll('.nav-item').forEach(el => {
                el.classList.remove('bg-blue-50', 'text-blue-600', 'shadow-sm');
                el.classList.add('text-slate-500');
            });
            const activeNav = document.getElementById(`nav-${viewId}`);
            if (activeNav) {
                activeNav.classList.remove('text-slate-500');
                activeNav.classList.add('bg-blue-50', 'text-blue-600', 'shadow-sm');
            }

            if (window.innerWidth < 1024) document.getElementById('sidebar').classList.add('-translate-x-full');
            if (viewId === 'dashboard') renderStats();
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }

        function toggleNotifications() {
            document.getElementById('notifDropdown').classList.toggle('hidden');
        }

        // --- DASHBOARD RENDERER ---
        function updateDashboardDate(val) {
            state.filterDate = val;
            renderStats();
        }

        function renderStats() {
            // Filter by selected date
            const targetDate = state.filterDate;
            const dailyVisits = state.visits.filter(v => v.date === targetDate);

            const total = dailyVisits.length;
            const active = dailyVisits.filter(v => v.status === 'checked_in').length;
            const pending = dailyVisits.filter(v => v.status === 'pending').length;
            const rejected = dailyVisits.filter(v => v.status === 'rejected').length;

            const statsHTML = `
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-start mb-4"><div class="p-3 bg-blue-50 text-blue-600 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-colors"><i data-lucide="users" class="w-6 h-6"></i></div>
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-lg">${targetDate}</span></div>
                    <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Total Kunjungan</h3><p class="text-3xl font-bold text-slate-800 mt-1">${total}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-start mb-4"><div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition-colors"><i data-lucide="user-check" class="w-6 h-6"></i></div>
                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">Active</span></div>
                    <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Sedang Berkunjung</h3><p class="text-3xl font-bold text-slate-800 mt-1">${active}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-start mb-4"><div class="p-3 bg-amber-50 text-amber-600 rounded-xl group-hover:bg-amber-500 group-hover:text-white transition-colors"><i data-lucide="clock" class="w-6 h-6"></i></div>
                     <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">Pending</span></div>
                    <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Menunggu Respon</h3><p class="text-3xl font-bold text-slate-800 mt-1">${pending}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-start mb-4"><div class="p-3 bg-rose-50 text-rose-600 rounded-xl group-hover:bg-rose-600 group-hover:text-white transition-colors"><i data-lucide="slash" class="w-6 h-6"></i></div></div>
                    <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wide">Ditolak / Batal</h3><p class="text-3xl font-bold text-slate-800 mt-1">${rejected}</p>
                </div>
            `;
            document.getElementById('statsContainer').innerHTML = statsHTML;

            // Recent Activity (Show all recent, not just filtered date)
            const activityHTML = state.visits.slice(0, 6).map(v => `
                 <div class="p-3 rounded-xl hover:bg-slate-50 transition-colors flex items-center gap-3 cursor-pointer group">
                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-sm border-2 border-white shadow-sm group-hover:border-blue-200 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">${v.guestName.charAt(0)}</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-800 truncate">${v.guestName}</p>
                        <p class="text-xs text-slate-500 truncate">${v.status === 'checked_in' ? 'Sedang di' : 'Ingin ke'} <span class="font-medium text-slate-700">${v.dept}</span></p>
                    </div>
                    <div class="text-right">
                         <span class="text-xs font-bold text-slate-400 block">${v.time}</span>
                         <span class="text-[10px] font-bold uppercase tracking-wider ${getStatusColor(v.status)}">${getStatusText(v.status)}</span>
                    </div>
                </div>
            `).join('');
            document.getElementById('recentActivity').innerHTML = activityHTML;
            lucide.createIcons();
        }

        // --- GUEST MANAGEMENT ---
        function populateGuestFilter() {
            const companies = [...new Set(state.guests.map(g => g.company))];
            const html = companies.map(c =>
                `<button onclick="renderGuests('${c}')" class="w-full text-left px-2 py-1 text-sm text-slate-600 hover:bg-slate-50 rounded-lg truncate">${c}</button>`
                ).join('');
            document.getElementById('guestFilterOptions').innerHTML = html;
        }

        function renderGuests(filter = '') {
            const filtered = state.guests.filter(g =>
                g.name.toLowerCase().includes(filter.toLowerCase()) ||
                g.company.toLowerCase().includes(filter.toLowerCase()) ||
                g.email.toLowerCase().includes(filter.toLowerCase())
            );

            const html = filtered.map(g => `
                <tr class="hover:bg-slate-50/80 group transition-colors border-b border-slate-50 last:border-0">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-sm font-bold text-slate-600 shadow-inner">${g.name.charAt(0)}</div>
                            <div>
                                <div class="font-bold text-slate-800">${g.name}</div>
                                <div class="text-xs text-slate-500 font-medium bg-slate-100 inline-block px-1.5 rounded mt-0.5 text-[10px]">ID: ${g.nik}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-medium text-slate-700 block">${g.company}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-slate-700 flex items-center gap-2"><i data-lucide="mail" class="w-3 h-3 text-slate-400"></i> ${g.email}</div>
                        <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-2"><i data-lucide="phone" class="w-3 h-3 text-slate-400"></i> ${g.phone}</div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button onclick="editGuest(${g.id})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit"><i data-lucide="edit-2" class="w-4 h-4"></i></button>
                            <button onclick="openDeleteModal('guest', ${g.id})" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </div>
                    </td>
                </tr>
            `).join('');
            document.getElementById('guestTableBody').innerHTML = html ||
                '<tr><td colspan="4" class="text-center py-6 text-slate-400">Data tidak ditemukan</td></tr>';
            lucide.createIcons();
        }

        // --- GENERIC MODALS ---
        function openModal(id) {
            document.getElementById(id).classList.add('active');
            if (id === 'visitModal') populateGuestSelect();
            if (id === 'calendarModal') renderCalendar();
            if (id === 'unitModal') document.getElementById('unitForm').reset();
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            if (id === 'guestModal') document.getElementById('guestForm').reset();
            if (id === 'visitModal') document.getElementById('visitForm').reset();
            if (id === 'unitModal') document.getElementById('unitOriginalCode').value = '';
        }

        // --- DELETE MODAL ---
        function openDeleteModal(type, id) {
            state.deleteTarget = {
                type,
                id
            };
            const modal = document.getElementById('deleteModal');
            modal.classList.add('active');

            // Set up confirm button
            const btn = document.getElementById('confirmDeleteBtn');
            btn.onclick = () => performDelete();
        }

        function performDelete() {
            if (!state.deleteTarget) return;
            const {
                type,
                id
            } = state.deleteTarget;

            if (type === 'guest') {
                state.guests = state.guests.filter(g => g.id !== id);
                renderGuests();
                populateGuestFilter();
                showToast('Data tamu telah dihapus', 'neutral');
            } else if (type === 'unit') {
                state.units = state.units.filter(u => u.code !== id);
                renderUnits();
                populateUnitSelect();
                showToast('Divisi berhasil dihapus', 'neutral');
            }

            closeModal('deleteModal');
            state.deleteTarget = null;
        }

        // --- GUEST SAVE ---
        function saveGuest(e) {
            e.preventDefault();
            const id = document.getElementById('guestId').value;
            const newGuest = {
                id: id ? parseInt(id) : Date.now(),
                name: document.getElementById('guestName').value,
                nik: document.getElementById('guestNik').value,
                company: document.getElementById('guestCompany').value,
                email: document.getElementById('guestEmail').value,
                phone: document.getElementById('guestPhone').value,
            };

            if (id) {
                const idx = state.guests.findIndex(g => g.id == id);
                state.guests[idx] = newGuest;
                showToast('Data tamu diperbarui', 'success');
            } else {
                state.guests.push(newGuest);
                showToast('Tamu baru ditambahkan', 'success');
            }
            closeModal('guestModal');
            renderGuests();
            populateGuestFilter();
        }

        function editGuest(id) {
            const g = state.guests.find(g => g.id === id);
            document.getElementById('guestId').value = g.id;
            document.getElementById('guestName').value = g.name;
            document.getElementById('guestNik').value = g.nik;
            document.getElementById('guestCompany').value = g.company;
            document.getElementById('guestEmail').value = g.email;
            document.getElementById('guestPhone').value = g.phone;
            openModal('guestModal');
        }

        // --- UNIT MANAGEMENT ---
        function populateUnitSelect() {
            const select = document.getElementById('visitDept');
            select.innerHTML = state.units.map(u => `<option value="${u.code}">${u.name}</option>`).join('');
        }

        function renderUnits() {
            const html = state.units.map(u => `
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all group hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl ${u.color} shadow-lg shadow-blue-100 flex items-center justify-center font-bold text-white text-lg">${u.code}</div>
                         <div class="relative group/menu">
                            <button class="text-slate-300 hover:text-slate-500 bg-slate-50 p-1 rounded-lg"><i data-lucide="more-horizontal" class="w-5 h-5"></i></button>
                            <div class="hidden group-hover/menu:block absolute right-0 mt-1 w-24 bg-white shadow-xl rounded-lg border border-slate-100 p-1 z-10">
                                <button onclick="editUnit('${u.code}')" class="w-full text-left text-xs p-2 hover:bg-slate-50 rounded text-slate-600">Edit</button>
                                <button onclick="openDeleteModal('unit', '${u.code}')" class="w-full text-left text-xs p-2 hover:bg-red-50 rounded text-red-600">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <h3 class="font-bold text-slate-800 text-lg mb-1">${u.name}</h3>
                    <p class="text-sm text-slate-500 mb-6 font-medium">Head: ${u.head}</p>
                    
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                             <span>Tingkat Kunjungan</span>
                             <span>${u.visits} Visits</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="${u.color} h-2 rounded-full opacity-80" style="width: ${(u.visits/250)*100}%"></div>
                        </div>
                    </div>
                </div>
            `).join('');
            document.getElementById('unitsGrid').innerHTML = html;
            lucide.createIcons();
        }

        function saveUnit(e) {
            e.preventDefault();
            const originalCode = document.getElementById('unitOriginalCode').value;
            const newUnit = {
                name: document.getElementById('unitName').value,
                code: document.getElementById('unitCode').value,
                color: document.getElementById('unitColor').value,
                head: document.getElementById('unitHead').value,
                visits: 0 // New unit starts at 0
            };

            if (originalCode) {
                const idx = state.units.findIndex(u => u.code === originalCode);
                newUnit.visits = state.units[idx].visits; // Preserve visits
                state.units[idx] = newUnit;
                showToast('Divisi berhasil diperbarui', 'success');
            } else {
                state.units.push(newUnit);
                showToast('Divisi baru ditambahkan', 'success');
            }
            closeModal('unitModal');
            renderUnits();
            populateUnitSelect();
        }

        function editUnit(code) {
            const u = state.units.find(u => u.code === code);
            document.getElementById('unitOriginalCode').value = u.code;
            document.getElementById('unitName').value = u.name;
            document.getElementById('unitCode').value = u.code;
            document.getElementById('unitColor').value = u.color;
            document.getElementById('unitHead').value = u.head;
            openModal('unitModal');
        }

        // --- VISIT MANAGEMENT ---
        function populateGuestSelect() {
            const select = document.getElementById('visitGuestSelect');
            select.innerHTML = '<option value="">-- Pilih Tamu Terdaftar --</option>' +
                state.guests.map(g => `<option value="${g.id}">${g.name} - ${g.company}</option>`).join('');
        }

        function saveVisit(e) {
            e.preventDefault();
            const guestId = document.getElementById('visitGuestSelect').value;
            const guest = state.guests.find(g => g.id == guestId);
            const deptCode = document.getElementById('visitDept').value;
            const dept = state.units.find(u => u.code === deptCode)?.name || deptCode;

            const newVisit = {
                id: Date.now(),
                guestId: guest.id,
                guestName: guest.name,
                host: document.getElementById('visitHost').value,
                dept: dept,
                purpose: document.getElementById('visitPurpose').value,
                status: 'checked_in',
                time: new Date().toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                }),
                date: new Date().toISOString().split('T')[0]
            };

            state.visits.unshift(newVisit);
            // Increment unit visit count mock
            const uIdx = state.units.findIndex(u => u.code === deptCode);
            if (uIdx > -1) state.units[uIdx].visits++;

            showToast('Kunjungan baru berhasil dicatat', 'success');
            closeModal('visitModal');
            renderVisits();
            renderStats();
            renderUnits();
        }

        function setVisitView(mode) {
            state.visitViewMode = mode;
            const btnList = document.getElementById('btn-view-list');
            const btnKanban = document.getElementById('btn-view-kanban');

            if (mode === 'list') {
                btnList.className =
                    'px-4 py-1.5 text-sm font-medium rounded-lg bg-white shadow-sm text-slate-800 transition-all';
                btnKanban.className =
                    'px-4 py-1.5 text-sm font-medium rounded-lg text-slate-500 hover:text-slate-800 transition-all';
            } else {
                btnList.className =
                    'px-4 py-1.5 text-sm font-medium rounded-lg text-slate-500 hover:text-slate-800 transition-all';
                btnKanban.className =
                    'px-4 py-1.5 text-sm font-medium rounded-lg bg-white shadow-sm text-slate-800 transition-all';
            }

            document.getElementById('visitListView').classList.toggle('hidden', mode !== 'list');
            document.getElementById('visitKanbanView').classList.toggle('hidden', mode !== 'kanban');

            renderVisits();
        }

        function renderVisits() {
            const filter = document.getElementById('visitSearchInput').value.toLowerCase();
            const filteredVisits = state.visits.filter(v =>
                v.guestName.toLowerCase().includes(filter) ||
                v.host.toLowerCase().includes(filter) ||
                v.dept.toLowerCase().includes(filter)
            );

            // List View
            const listHtml = filteredVisits.map(v => {
                let statusBadge = '';
                let statusClass = '';
                if (v.status === 'checked_in') {
                    statusBadge = 'Active';
                    statusClass = 'bg-emerald-100 text-emerald-700 ring-emerald-600/20';
                } else if (v.status === 'pending') {
                    statusBadge = 'Pending';
                    statusClass = 'bg-amber-100 text-amber-700 ring-amber-600/20';
                } else if (v.status === 'completed') {
                    statusBadge = 'Selesai';
                    statusClass = 'bg-slate-100 text-slate-600 ring-slate-600/20';
                } else {
                    statusBadge = 'Ditolak';
                    statusClass = 'bg-red-100 text-red-700 ring-red-600/20';
                }

                let actions = '';
                if (v.status === 'pending') {
                    actions =
                        `<button onclick="updateVisitStatus(${v.id}, 'checked_in')" class="text-xs bg-emerald-600 text-white px-2.5 py-1.5 rounded-lg hover:bg-emerald-700 mr-1 shadow-sm font-medium">Terima</button>
                               <button onclick="updateVisitStatus(${v.id}, 'rejected')" class="text-xs bg-white border border-slate-200 text-red-600 px-2.5 py-1.5 rounded-lg hover:bg-red-50 font-medium">Tolak</button>`;
                } else if (v.status === 'checked_in') {
                    actions =
                        `<button onclick="updateVisitStatus(${v.id}, 'completed')" class="text-xs bg-slate-800 text-white px-2.5 py-1.5 rounded-lg hover:bg-slate-900 shadow-sm font-medium flex items-center gap-1"><i data-lucide="log-out" class="w-3 h-3"></i> Check-out</button>`;
                } else {
                    actions = `<span class="text-xs text-slate-400 font-medium italic">Closed</span>`;
                }

                return `
                <tr class="hover:bg-slate-50 border-b border-slate-50 last:border-0 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">${v.guestName}</div>
                        <div class="text-xs text-slate-500 font-medium bg-slate-100 px-1.5 py-0.5 rounded inline-block mt-1">Host: ${v.host}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">${v.dept}</td>
                    <td class="px-6 py-4 text-sm text-slate-600"><i data-lucide="clock" class="inline w-3 h-3 mr-1 text-slate-400"></i> ${v.time}</td>
                    <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full text-xs font-bold ring-1 ring-inset ${statusClass}">${statusBadge}</span></td>
                    <td class="px-6 py-4 text-right">${actions}</td>
                </tr>`;
            }).join('');
            document.getElementById('visitTableBody').innerHTML = listHtml ||
                '<tr><td colspan="5" class="text-center py-8 text-slate-400 italic">Tidak ada kunjungan ditemukan</td></tr>';

            // Kanban View
            const columns = [{
                    id: 'pending',
                    title: 'Menunggu',
                    color: 'bg-amber-100 text-amber-800',
                    bar: 'bg-amber-400'
                },
                {
                    id: 'checked_in',
                    title: 'Sedang Berkunjung',
                    color: 'bg-emerald-100 text-emerald-800',
                    bar: 'bg-emerald-500'
                },
                {
                    id: 'completed',
                    title: 'Selesai / History',
                    color: 'bg-slate-100 text-slate-700',
                    bar: 'bg-slate-400'
                }
            ];

            const kanbanHtml = columns.map(col => `
                <div class="bg-slate-50 p-4 rounded-2xl h-full flex flex-col border border-slate-100">
                    <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200">
                        <div class="flex items-center gap-2">
                             <div class="w-2 h-2 rounded-full ${col.bar}"></div>
                             <h3 class="font-bold text-slate-700">${col.title}</h3>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-white text-slate-600 shadow-sm border border-slate-100">${filteredVisits.filter(v => v.status === col.id).length}</span>
                    </div>
                    <div class="space-y-3 flex-1 overflow-y-auto pr-1">
                        ${filteredVisits.filter(v => v.status === col.id).map(v => `
                                <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-all cursor-pointer group relative overflow-hidden">
                                    <div class="absolute left-0 top-0 bottom-0 w-1 ${col.bar}"></div>
                                    <div class="flex justify-between items-start mb-2 pl-2">
                                        <span class="text-[10px] font-bold text-slate-400 flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3"></i> ${v.time}</span>
                                        <button class="text-slate-300 hover:text-slate-500"><i data-lucide="more-horizontal" class="w-4 h-4"></i></button>
                                    </div>
                                    <div class="pl-2">
                                        <h4 class="font-bold text-slate-800 text-sm">${v.guestName}</h4>
                                        <p class="text-xs text-slate-500 mt-1 font-medium">${v.dept}</p>
                                        <div class="mt-2 text-xs bg-slate-50 p-1.5 rounded text-slate-600 border border-slate-100 truncate">${v.purpose || 'Kunjungan Umum'}</div>
                                    </div>
                                    
                                    ${v.status === 'pending' ? `<div class="mt-3 flex gap-2 pl-2"><button onclick="updateVisitStatus(${v.id}, 'checked_in')" class="flex-1 text-xs bg-emerald-50 text-emerald-700 py-1.5 rounded-lg hover:bg-emerald-100 font-bold border border-emerald-100">Terima</button></div>` : ''}
                                    ${v.status === 'checked_in' ? `<div class="mt-3 flex gap-2 pl-2"><button onclick="updateVisitStatus(${v.id}, 'completed')" class="flex-1 text-xs bg-slate-800 text-white py-1.5 rounded-lg hover:bg-slate-700 font-bold shadow-sm">Check-out</button></div>` : ''}
                                </div>
                            `).join('')}
                    </div>
                </div>
            `).join('');
            document.getElementById('visitKanbanView').innerHTML = kanbanHtml;

            lucide.createIcons();
        }

        function updateVisitStatus(id, newStatus) {
            const idx = state.visits.findIndex(v => v.id === id);
            if (idx > -1) {
                state.visits[idx].status = newStatus;
                if (newStatus === 'checked_in') state.visits[idx].time = new Date().toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                renderVisits();
                renderStats();

                let msg = '';
                if (newStatus === 'checked_in') msg = 'Status diperbarui: Tamu Check-in';
                if (newStatus === 'completed') msg = 'Status diperbarui: Tamu Check-out';
                if (newStatus === 'rejected') msg = 'Kunjungan ditolak';
                showToast(msg, 'success');
            }
        }

        function getStatusColor(status) {
            if (status === 'checked_in') return 'text-emerald-600';
            if (status === 'pending') return 'text-amber-600';
            if (status === 'completed') return 'text-slate-500';
            return 'text-red-500';
        }

        function getStatusText(status) {
            if (status === 'checked_in') return 'Active';
            if (status === 'pending') return 'Waiting';
            if (status === 'completed') return 'Done';
            return 'Rejected';
        }

        // --- SCHEDULE & CALENDAR ---
        function renderSchedule() {
            // Display next 5 visits as schedule
            const scheduleVisits = state.visits.slice(0, 5);

            const html = scheduleVisits.map((v, i) => `
                 <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-white hover:shadow-sm transition-all group">
                    <div class="flex flex-col items-center justify-center bg-white w-16 h-16 rounded-xl shadow-sm border border-slate-100 text-slate-800 flex-shrink-0">
                        <span class="text-[10px] font-bold uppercase text-red-500 tracking-wider">Okt</span>
                        <span class="text-xl font-bold">2${8 + (i%2)}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-slate-800 text-base truncate group-hover:text-blue-600 transition-colors">${v.guestName}</h4>
                        <div class="flex items-center gap-2 mt-1">
                             <span class="text-xs font-bold text-slate-500 bg-white px-2 py-0.5 rounded border border-slate-200">${v.time}</span>
                             <span class="text-xs text-slate-400">•</span>
                             <span class="text-xs text-slate-600 truncate">${v.dept}</span>
                        </div>
                    </div>
                    <button onclick="showVisitDetail(${v.id})" class="w-8 h-8 flex items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all"><i data-lucide="chevron-right" class="w-5 h-5"></i></button>
                </div>
            `).join('');
            document.getElementById('scheduleList').innerHTML = html ||
                '<div class="text-center text-slate-400 py-4">Belum ada jadwal</div>';
            lucide.createIcons();
        }

        function renderCalendar() {
            const date = state.calendarCurrentDate;
            const year = date.getFullYear();
            const month = date.getMonth(); // 0-11

            // Update Title
            const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September",
                "Oktober", "November", "Desember"
            ];
            document.getElementById('calendarTitle').innerText = `${monthNames[month]} ${year}`;

            // Calculate days
            const firstDay = new Date(year, month, 1).getDay(); // 0 = Sunday
            // HTML Header: Min(0), Sen(1)... so direct mapping

            const daysInMonth = new Date(year, month + 1, 0).getDate();

            const grid = document.getElementById('calendarGrid');
            grid.innerHTML = '';

            // Empty slots for days before start
            for (let i = 0; i < firstDay; i++) {
                grid.innerHTML += `<div></div>`;
            }

            // Days
            for (let d = 1; d <= daysInMonth; d++) {
                const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
                // Find visits
                const visitCount = state.visits.filter(v => v.date === dateStr).length;

                let bgClass = 'text-slate-600 hover:bg-slate-50 bg-white border-slate-100';
                let content = `${d}`;

                if (visitCount > 0) {
                    bgClass = 'bg-blue-50 text-blue-700 font-bold border-blue-200 shadow-sm';
                    content +=
                        `<div class="mt-1 text-[10px] bg-blue-200 text-blue-800 rounded-full px-1.5">${visitCount} Tamu</div>`;
                }

                // Check if today
                const today = new Date();
                if (d === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                    bgClass += ' ring-2 ring-blue-500 ring-offset-2 z-10';
                }

                grid.innerHTML += `
                    <div class="aspect-square flex flex-col items-center justify-center rounded-xl border ${bgClass} cursor-pointer transition-all text-sm p-1 hover:scale-105" onclick="showToast('Kunjungan tanggal ${d}: ${visitCount}', 'info')">
                        ${content}
                    </div>
                `;
            }
        }

        function changeMonth(offset) {
            state.calendarCurrentDate.setMonth(state.calendarCurrentDate.getMonth() + offset);
            renderCalendar();
            lucide.createIcons();
        }

        function showVisitDetail(id) {
            const v = state.visits.find(v => v.id === id);
            if (!v) return;

            const html = `
                 <div class="bg-slate-50 p-4 rounded-xl mb-4">
                     <div class="text-xs font-bold text-slate-400 uppercase mb-1">Tamu</div>
                     <div class="font-bold text-slate-800 text-lg">${v.guestName}</div>
                 </div>
                 <div class="grid grid-cols-2 gap-4">
                      <div>
                          <div class="text-xs font-bold text-slate-400 uppercase mb-1">Waktu</div>
                          <div class="font-medium text-slate-700">${v.time}</div>
                      </div>
                      <div>
                          <div class="text-xs font-bold text-slate-400 uppercase mb-1">Tanggal</div>
                          <div class="font-medium text-slate-700">${v.date}</div>
                      </div>
                 </div>
                 <div class="pt-4 border-t border-slate-100 mt-2">
                      <div class="text-xs font-bold text-slate-400 uppercase mb-1">Bertemu</div>
                      <div class="font-medium text-slate-800">${v.host} <span class="text-slate-400 font-normal">(${v.dept})</span></div>
                 </div>
                 <div class="pt-4">
                      <div class="text-xs font-bold text-slate-400 uppercase mb-1">Keperluan</div>
                      <div class="p-3 bg-white border border-slate-200 rounded-lg text-sm text-slate-600 italic">"${v.purpose || '-'}"</div>
                 </div>
                 <div class="pt-4 mt-2">
                     <span class="block text-center text-xs font-bold uppercase text-slate-400 mb-2">Status Kunjungan</span>
                     <div class="w-full py-2 text-center rounded-lg font-bold text-sm ${getStatusColor(v.status)} bg-slate-50 border border-slate-100">${getStatusText(v.status)}</div>
                 </div>
             `;
            document.getElementById('detailContent').innerHTML = html;
            openModal('detailModal');
        }

        // --- REPORTS RENDERER ---
        function renderReports() {
            const items = [{
                    label: 'Jan',
                    val: 120
                }, {
                    label: 'Feb',
                    val: 145
                }, {
                    label: 'Mar',
                    val: 90
                },
                {
                    label: 'Apr',
                    val: 160
                }, {
                    label: 'Mei',
                    val: 200
                }, {
                    label: 'Jun',
                    val: 180
                }
            ];
            const max = 200;
            const html = items.map(item => `
                <div class="flex items-center gap-4 group">
                    <span class="w-12 text-sm font-bold text-slate-400 group-hover:text-slate-600 transition-colors">${item.label}</span>
                    <div class="flex-1 h-4 bg-slate-50 rounded-full overflow-hidden border border-slate-100">
                        <div class="h-full bg-gradient-to-r from-blue-400 to-blue-600 rounded-full shadow-[0_0_10px_rgba(59,130,246,0.3)] relative group-hover:brightness-110 transition-all" style="width: 0%" onload="this.style.width='${(item.val/max)*100}%'">
                            <script>setTimeout(() => document.currentScript.previousElementSibling.style.width = '${(item.val/max)*100}%', 100)<\/script>
                        </div>
                    </div>
                    <span class="w-12 text-sm font-bold text-slate-800 text-right">${item.val}</span>
                </div>
             `).join('');
            document.getElementById('monthlyReport').innerHTML = html;
        }

        function exportToCSV() {
            let csvContent = "data:text/csv;charset=utf-8,ID,Nama Tamu,Tujuan,Waktu,Keperluan,Status\n";
            state.visits.forEach(v => {
                csvContent +=
                    `${v.id},"${v.guestName}","${v.dept}","${v.time}","${v.purpose || '-'}","${v.status}"\n`;
            });
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `Laporan_Kunjungan_${new Date().toISOString().split('T')[0]}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            showToast('Laporan berhasil diunduh (CSV)', 'success');
        }

        // --- SCAN QR ---
        function openScanModal() {
            openModal('scanModal');
        }

        function simulateScanSuccess() {
            // Pick random guest
            const guest = state.guests[Math.floor(Math.random() * state.guests.length)];
            const newVisit = {
                id: Date.now(),
                guestId: guest.id,
                guestName: guest.name,
                host: 'Front Desk',
                dept: 'Lobby',
                status: 'checked_in',
                time: new Date().toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                }),
                date: new Date().toISOString().split('T')[0],
                purpose: 'QR Scan Check-in'
            };
            state.visits.unshift(newVisit);
            closeModal('scanModal');
            renderVisits();
            renderStats();
            showToast(`QR Scan Berhasil: ${guest.name} Check-in`, 'success');
            switchTab('visits');
        }

        // --- GLOBAL SEARCH ---
        function handleGlobalSearch(val) {
            val = val.toLowerCase();
            if (val.length < 2) return;

            // Simple logic: if on Guest page, filter guests. If on Visit page, filter visits.
            // If on dashboard, maybe just jump to visits?

            if (state.currentView === 'dashboard') {
                const hasMatch = state.guests.some(g => g.name.toLowerCase().includes(val));
                if (hasMatch) {
                    switchTab('guests');
                    document.getElementById('guestSearchInput').value = val;
                    renderGuests(val);
                }
            } else if (state.currentView === 'guests') {
                document.getElementById('guestSearchInput').value = val;
                renderGuests(val);
            } else if (state.currentView === 'visits') {
                document.getElementById('visitSearchInput').value = val;
                renderVisits();
            }
        }

        // --- UTILS ---
        function showToast(message, type = "info") {
            const container = document.getElementById("toast-container");

            const toast = document.createElement("div");
            toast.className = `toast-alert toast-${type}`;

            let icon = "bi-info-circle-fill";
            if (type === "success") icon = "bi-check-circle-fill";
            if (type === "error") icon = "bi-x-circle-fill";

            toast.innerHTML = `
    <i class="bi ${icon}"></i>
    <span>${message}</span>
  `;

            container.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = "slideOut .3s ease forwards";
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }


        // Initial setup
        document.addEventListener('DOMContentLoaded', () => {
            // Lucide is called in handleLogin
        });
    </script>
    <script type="module" src="/index.tsx"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>


</body>

</html>
