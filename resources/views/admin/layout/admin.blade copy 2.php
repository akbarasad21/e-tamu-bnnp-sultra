<!DOCTYPE html>
<html lang="en">
{{-- <html lang="en" data-theme="light"> --}}


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Tamu</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin-assets/css/bootstrap.css">

    <link rel="stylesheet" href="admin-assets/vendors/iconly/bold.css">

    <link rel="stylesheet" href="admin-assets/datatable.css">


    <link rel="stylesheet" href="admin-assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="admin-assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="admin-assets/css/app.css">
    <link rel="shortcut icon" href="{{ asset('home-assets/img/Logo_bnn.png') }}" type="image/x-icon">




</head>

<body>
    <div id="app">
        <div class="page-heading">
            <div class="page-title">
                @include('admin.components.sidebar')
                @yield('main-content')
                @include('admin.components.footer')
            </div>
        </div>
    </div>

    {{-- <div id="app" class="d-flex">
        @include('admin.components.sidebar')
        <div id="main" class="flex-grow-1 d-flex flex-column">
            @yield('main-content')
            @include('admin.components.footer')
        </div>
    </div> --}}

    <script src="admin-assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="admin-assets/js/bootstrap.bundle.min.js"></script>
    {{-- 
    <script src="admin-assets/vendors/simple-datatables/simple-datatables.js"></script> --}}
    {{-- <script>
        // Simple Datatable
        let table1 = document.querySelector('#table1');
        let dataTable = new simpleDatatables.DataTable(table1);
    </script> --}}



    {{-- <link rel="stylesheet"
      href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.min.css" /> --}}
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables core -->
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.min.css"> --}}
    <script src="admin-assets/datatable.js"></script>

    <!-- Buttons extension -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.5/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/2.3.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.5/js/buttons.print.min.js"></script>
    <!-- Optional: JSZip untuk export Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <script>

        $(document).ready(function() {

            $.fn.dataTable.ext.search.push(function(settings, data) {
                if (settings.nTable.id !== 'table1') return true;

                const bidang = $('#filterBidang').val();
                const bulan = $('#filterbulan').val();
                const tahun = $('#filterTahun').val();

                const tanggalText = data[5]; // Tanggal Kunjungan
                const unit = data[6]; // Bidang / Unit


                // Filter Bidang
                if (bidang && unit !== bidang) return false;

                // Filter Bulan & Tahun
                if (bulan || tahun) {
                    if (!tanggalText) return false;

                    // contoh: "6 Februari 2026"
                    const parts = tanggalText.split(' ');
                    const rowBulan = parts[1];
                    const rowTahun = parts[2];


                    if (bulan && rowBulan !== bulan) return false;
                    if (tahun && rowTahun !== tahun) return false;
                }


                return true;
            });

            var table = $('#table1').DataTable({
                dom: "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 text-end'f>>" +
                    // entries + search
                    "rt" + // table
                    "<'row mt-3'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 d-flex justify-content-end'p>>",
                responsive: true, // <-- ini
                // scrollX: true,

                initComplete: function() {
                    $('#table1')
                        .removeClass('d-none')
                        .addClass('dt-ready');
                },

                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="bi bi-file-earmark-excel me-1"></i> Export Excel', // icon Bootstrap
                    title: 'Data Kunjungan BNNP Sultra',
                    className: 'btn btn-success  btn-sm btn-export-top', // Bootstrap btn + ukuran
                    init: function(api, node, config) {
                        $(node).removeClass('dt-button'); // hapus style default
                    },
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                        format: {
                            body: function(data, row, column, node) {

                                // Kolom nomor
                                if (column === 0) {
                                    return row + 1;
                                }

                                // KOLOM FOTO (index 6)
                                if (column === 8) {
                                    return $(node).data('export') ?? '';
                                }

                                if (column === 9) {
                                    return $(node).data('export') ?? '';
                                }

                                return data;
                            }
                        }
                    }
                }],

                columnDefs: [{
                        targets: [2, 3, 4, 7, 8, 9],
                        visible: false
                    },
                    {
                        targets: [0, 10],
                        orderable: false,
                        className: 'text-center'
                    }
                ]
            });

            table.on('order.dt search.dt', function() {
                table.column(0, {
                    search: 'applied',
                    order: 'applied'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            }).draw();

            // $(document).ready(function() {

            //     let table = $('#table1').DataTable({
            //         columnDefs: [{
            //             targets: 0,
            //             searchable: false,
            //             orderable: false
            //         }],
            //         order: [
            //             [1, 'asc']
            //         ]
            //     });

            //     table.on('order.dt search.dt', function() {
            //         table.column(0, {
            //             search: 'applied',
            //             order: 'applied'
            //         }).nodes().each(function(cell, i) {
            //             let pageInfo = table.page.info();
            //             cell.innerHTML = pageInfo.start + i + 1;

            //         });
            //     }).draw();
            // });

            // Trigger ulang filter (berkesinambungan)
            $('#filterBidang, #filterbulan, #filterTahun').on('change', function() {
                table.draw();
            });


            // Event tombol export manual
            $('#exportExcel').on('click', function() {
                table.button('.buttons-excel').trigger(); // trigger tombol excel default
            });

            // // FILTER BIDANG
            // $('#filterBidang').on('change', function() {
            //     table.column(6).search(this.value).draw();
            // });

            // // FILTER Bulan
            // $('#filterbulan').on('change', function() {
            //     table.column(5).search(this.value).draw();
            // });

            // // FILTER Bulan
            // $('#filterTahun').on('change', function() {
            //     table.column(5).search(this.value).draw();
            // });

        });

        $(document).ready(function() {

            var table = $('#table2').DataTable({
                dom: "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 text-end'f>>" +
                    // entries + search
                    "rt" + // table
                    "<'row mt-3'<'col-sm-12 col-md-6'i><'col-sm-12 col-md-6 d-flex justify-content-end'p>>",
                    responsive: true, // <-- ini

                // buttons: [
                // {
                // extend: 'excelHtml5',
                // text: '<i class="bi bi-file-earmark-excel me-1"></i> Export Excel', // icon Bootstrap
                // title: 'Data Kunjungan',
                // className: 'btn btn-success btn-sm btn-export-top', // Bootstrap btn + ukuran
                // init: function(api, node, config) {
                // $(node).removeClass('dt-button'); // hapus style default
                // },
                // exportOptions: {
                // columns: [0,1,2,3,4,5,6],
                // format: {
                // body: function (data, row, column, node) {
                // if(column === 0) return row + 1;
                // return data;
                // }
                // }
                // }
                // }
                // ],

                columnDefs: [{
                    targets: [0],
                    orderable: false,
                    className: 'text-center'
                }]


            });

            table.on('order.dt search.dt', function() {
                table.column(0, {
                    search: 'applied',
                    order: 'applied'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            }).draw();


        });
    </script>

    <script src="admin-assets/js/main.js"></script>
    <script src="admin-assets/vendors/apexcharts/apexcharts.js"></script>
    {{-- <script src="admin-assets/js/pages/dashboard.js"></script> --}}

    {{-- alert --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const alertEl = document.getElementById('successAlert');

            if (alertEl) {
                setTimeout(() => {
                    const alert = bootstrap.Alert.getOrCreateInstance(alertEl);
                    alert.close();
                }, 3000); // 3 detik
            }
        });
    </script>

    <style>
        #table1 {
            font-size: 12px;
            opacity: 0;
            transition: opacity .2s ease-in;
        }

        #table1.dt-ready {
            opacity: 1;
        }


        #table1 th,
        #table1 td {
            padding: 5px;
            text-align: left;
        }

        #table1 th {
            background-color: #ffffff;
            color: rgb(0, 0, 0);
        }

        #table1 tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        #table1 tbody tr:hover {
            background-color: #d1ecf1;
        }


        .container.p-0.mb-3 {
            margin-bottom: 15px;
        }

        .form-select-sm {
            font-size: 13px;
            padding: 4px 8px;
        }


        #table2 {
            font-size: 14px;
        }

        #table2 th,
        #table2 td {
            padding: 5px;
            text-align: Left;
        }

        #table2 th {
            background-color: #ffffff;
            color: rgb(0, 0, 0);
        }

        #table2 tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        #table2 tbody tr:hover {
            background-color: #d1ecf1;
        }
    </style>


</body>

</html>
