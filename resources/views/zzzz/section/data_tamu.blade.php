<!-- 2. GUESTS -->
<div id="guests" class="view-section space-y-6">
    <div class="flex justify-between items-center bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Tamu</h1>
            <p class="text-sm text-slate-500">Database pengunjung terdaftar</p>
        </div>
        <button onclick="openModal('guestModal')"
            class="bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 flex items-center gap-2 shadow-lg shadow-blue-200 transition-all active:scale-95 font-medium">
            <i data-lucide="plus" class="w-5 h-5"></i> Tambah Tamu
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex gap-4 bg-slate-50/50">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                <input type="text" id="guestSearchInput" placeholder="Filter berdasarkan nama, tujuan, atau email..."
                    class="input-bright w-full pl-10 pr-4 py-2.5 rounded-xl text-sm">
            </div>
            <!-- Filter Dropdown -->
            <div class="relative group">
                <button
                    class="px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium flex items-center gap-2 h-full">
                    <i data-lucide="filter" class="w-4 h-4"></i> Filter
                </button>
                <div
                    class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 z-10 p-2">
                    <div class="text-xs font-bold text-slate-400 uppercase px-2 py-1">By Instansi</div>
                    <div id="guestFilterOptions" class="space-y-1">
                        <!-- Populated via JS -->
                    </div>
                    <div class="border-t border-slate-100 mt-2 pt-2">
                        <button onclick="renderGuests()"
                            class="w-full text-left px-2 py-1 text-sm text-red-500 hover:bg-red-50 rounded-lg">Reset
                            Filter</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table id="guestTable" class="w-full text-sm">
                <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-left">Tanggal</th>
                        <th class="px-6 py-4 text-left">Tujuan</th>
                        <th class="px-6 py-4 text-left">Kontak</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">1</td>
                        <td class="px-6 py-4 font-medium">Akbar</td>
                        <td class="px-6 py-4">2025-01-01</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded bg-blue-50 text-blue-600">
                                Koordinasi
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span>08123456789</span>
                                <span class="text-xs text-slate-500">akbar@email.com</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button
                                class="btn-detail px-3 py-1.5 text-xs border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-500 hover:text-white transition"
                                data-nama="Akbar" data-tanggal="2025-01-01" data-tujuan="Koordinasi"
                                data-phone="08123456789" data-email="akbar@email.com"
                                data-foto="https://via.placeholder.com/300">
                                Detail
                            </button>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">2</td>
                        <td class="px-6 py-4 font-medium">Budi</td>
                        <td class="px-6 py-4">2025-01-02</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded bg-green-50 text-green-600">
                                Konsultasi
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span>08987654321</span>
                                <span class="text-xs text-slate-500">budi@email.com</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button
                                class="btn-detail px-3 py-1.5 text-xs border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-500 hover:text-white transition"
                                data-nama="Budi" data-tanggal="2025-01-02" data-tujuan="Konsultasi"
                                data-phone="08987654321" data-email="budi@email.com"
                                data-foto="https://via.placeholder.com/300">
                                Detail
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= MODAL DETAIL ================= -->
    <div id="detailModal" class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50">
        <div class="bg-white rounded-2xl w-full max-w-3xl shadow-xl overflow-hidden">

            <!-- HEADER -->
            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h3 class="font-bold text-lg">Detail Tamu</h3>
                <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <!-- BODY -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
                <div class="flex justify-center">
                    <img id="detailFoto" class="w-48 h-48 object-cover rounded-xl border">
                </div>

                <div class="md:col-span-2 space-y-4 text-sm">
                    <div>
                        <div class="text-slate-500">Nama</div>
                        <div id="detailNama" class="font-medium"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-slate-500">Tanggal</div>
                            <div id="detailTanggal"></div>
                        </div>
                        <div>
                            <div class="text-slate-500">Tujuan</div>
                            <span id="detailTujuan" class="px-2 py-1 text-xs rounded bg-blue-50 text-blue-600"></span>
                        </div>
                    </div>

                    <div>
                        <div class="text-slate-500">Kontak</div>
                        <div id="detailPhone"></div>
                        <div id="detailEmail" class="text-xs text-slate-500"></div>
                    </div>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="px-6 py-4 border-t text-right">
                <button onclick="closeDetailModal()"
                    class="px-4 py-2 text-sm rounded-lg bg-slate-100 hover:bg-slate-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>



    <button data-collapse-target="collapse"
        class="rounded-md bg-slate-800 py-2 px-4 border border-transparent text-center text-sm text-white transition-all shadow-md hover:shadow-lg focus:bg-slate-700 focus:shadow-none active:bg-slate-700 hover:bg-slate-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
        type="button">
        Open Collapse
    </button>
    <div data-collapse="collapse"
        class="block h-0 w-full basis-full overflow-hidden transition-all duration-300 ease-in-out">
        <div class="relative mx-auto flex w-8/12 flex-col rounded-lg bg-white border border-slate-200 shadow-sm mt-4">
            <div class="p-4">
                <p class="text-slate-600 font-light">
                    Use our Tailwind CSS collapse for your website. You can use if for
                    accordion, collapsible items and much more.
                </p>
            </div>
        </div>
    </div>

    <!-- ================= SCRIPT ================= -->
    <script>
        /* EVENT DETAIL */
        $(document).on('click', '.btn-detail', function() {
            openDetailModal({
                nama: $(this).data('nama'),
                tanggal: $(this).data('tanggal'),
                tujuan: $(this).data('tujuan'),
                phone: $(this).data('phone'),
                email: $(this).data('email'),
                foto: $(this).data('foto')
            });
        });

        /* MODAL */
        function openDetailModal(data) {
            $('#detailNama').text(data.nama);
            $('#detailTanggal').text(data.tanggal);
            $('#detailTujuan').text(data.tujuan);
            $('#detailPhone').text(data.phone);
            $('#detailEmail').text(data.email);
            $('#detailFoto').attr('src', data.foto);

            $('#detailModal').removeClass('hidden').addClass('flex');
        }

        function closeDetailModal() {
            $('#detailModal').addClass('hidden').removeClass('flex');
        }
    </script>


    <script>
        $(document).ready(function() {

            // CEGAH INIT DOBEL
            if ($.fn.DataTable.isDataTable('#guestTable')) {
                $('#guestTable').DataTable().destroy();
            }

            const table = $('#guestTable').DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                ordering: true,
                responsive: true,
                searching: true,
                dom: 'rt<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 px-4 py-4"li p>',
                columnDefs: [{
                    orderable: false,
                    targets: -1
                }],
                language: {
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ – _END_ dari _TOTAL_ data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        next: "›",
                        previous: "‹"
                    }
                }
            });

            // SEARCH CUSTOM TAILWIND
            $('#guestSearchInput').on('keyup', function() {
                table.search(this.value).draw();
            });
        });
    </script>



    <style>
        /* HILANGKAN SEARCH BAWAAN */
        .dataTables_filter {
            display: none !important;
        }

        /* FONT */
        .dataTables_wrapper {
            font-size: 0.875rem;
        }

        /* DROPDOWN SHOW ENTRIES */
        .dataTables_length select {
            padding: 6px 10px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            background-color: white;
            outline: none;
        }

        /* INFO TEXT */
        .dataTables_info {
            color: #64748b;
            font-size: 0.875rem;
        }

        /* PAGINATION */
        .dataTables_paginate {
            display: flex;
            gap: 6px;
        }

        .dataTables_paginate .paginate_button {
            padding: 6px 12px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background-color: white;
            color: #334155 !important;
            transition: all .2s ease;
        }

        .dataTables_paginate .paginate_button:hover {
            background-color: #2563eb;
            color: white !important;
            border-color: #2563eb;
        }

        .dataTables_paginate .paginate_button.current {
            background-color: #2563eb !important;
            color: white !important;
            border-color: #2563eb;
        }
    </style>
