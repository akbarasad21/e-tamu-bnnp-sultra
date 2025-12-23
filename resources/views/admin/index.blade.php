@extends('admin.layout.admin')
@section('main-content')
    <div id="main">
        <header class="mb-2">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Dashboard</h3>
                        <p class="text-subtitle text-muted">Ringkasan Aktivitas Kunjungan</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <section class="section">
                <!-- ROW CARD -->
                <div class="row g-3">
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card h-80">
                            <div class="card-body px-3 py-4-5">
                                <div class="row align-items-center">
                                    <div class="col-4">
                                        <div class="stats-icon purple">
                                            <i class="iconly-boldActivity"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <h6 class="text-muted font-semibold mb-1">Kunjungan Bulan Ini</h6>
                                        <h6 class="font-extrabold mb-0">{{ number_format($kunjunganBulanIni) }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card h-80">
                            <div class="card-body px-3 py-4-5">
                                <div class="row align-items-center">
                                    <div class="col-4">
                                        <div class="stats-icon blue">
                                            <i class="iconly-boldUser"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <h6 class="text-muted font-semibold mb-1">Total Pengunjung</h6>
                                        <h6 class="font-extrabold mb-0">{{ number_format($totalPengunjung) }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card h-80">
                            <div class="card-body px-3 py-4-5">
                                <div class="row align-items-center">
                                    <div class="col-4">
                                        <div class="stats-icon green">
                                            <i class="iconly-boldDocument"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <h6 class="text-muted font-semibold mb-1">Data Kunjungan Tercatat</h6>
                                        <h6 class="font-extrabold mb-0">{{ number_format($totalKunjungan) }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ROW CHART -->
                <div class="row mt-0">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Trafik Kunjungan</h4>
                            </div>
                            <div class="card-body">
                                <form id="filterTahunForm" method="GET" action="{{ route('dashboard') }}">
                                    <div class="row align-items-center mb-2">
                                        <div class="col-auto">
                                            <label class="form-label fw-semibold mb-0">Pilih Tahun</label>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <select name="tahun" class="form-select" onchange="this.form.submit()">

                                                @foreach ($tahunList as $y)
                                                    <option value="{{ $y }}"
                                                        {{ $tahun == $y ? 'selected' : '' }}>
                                                        {{ $y }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                </form>

                                {{-- <div class="row align-items-center mb-2">
                                    <div class="col-auto">
                                        <label class="form-label fw-semibold mb-0">Pilih Tahun</label>
                                    </div>

                                    <div class="col-md-3 col-6">
                                        <select name="tahun" class="form-select"
                                            onchange="document.getElementById('filterTahunForm').submit()">

                                            @foreach ($tahunList as $y)
                                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                                    {{ $y }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div> --}}
                                <div id="chart-profile-visit"></div>
                            </div>
                        </div>
                    </div>
                </div>
          
            </section>
        </div>
 

    <style>
        .card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .12);
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const labels = @json($labels);
            const data = @json($data);

            console.log('LABELS:', labels);
            console.log('DATA:', data);

            const options = {
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Jumlah Kunjungan',
                    data: data
                }],
                xaxis: {
                    categories: labels
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                dataLabels: {
                    enabled: false
                },
                colors: ['#0d6efd'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        opacityFrom: 0.4,
                        opacityTo: 0.1
                    }
                },
                tooltip: {
                    y: {
                        formatter: val => val + ' kunjungan'
                    }
                }
            };

            const el = document.querySelector("#chart-profile-visit");
            if (el) {
                new ApexCharts(el, options).render();
            }
        });
    </script>
@endsection
