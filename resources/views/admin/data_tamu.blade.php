@extends('admin.layout.admin')
@section('main-content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>
        <div class="page-heading">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Halaman Data Kunjungan</h3>
                        <p class="text-subtitle text-muted">Kelola dan Lihat Data Pengunjung</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Data Tamu</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-header">
                        Daftar Data Kunjungan BNNP Sultra
                    </div>


                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-light-success color-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-light-danger color-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-x-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        <div class="container-fluid p-0 mb-3">
                            <h6>Filter Data Kunjungan</h6>
                            <div class="d-flex gap-2 flex-wrap">
                                <div class="flex-grow-1" style="max-width: 350px;">
                                    <select id="filterBidang" class="form-select form-select-sm">
                                        <option value="">--Pilih Bidang Unit--</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->nama_unit }}">
                                                {{ $unit->nama_unit }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex-grow-1" style="max-width: 150px;">
                                    <select id="filterTahun" class="form-select form-select-sm">
                                        <option value="">--Pilih Tahun--</option>
                                        @foreach ($tahunList as $tahun)
                                            <option value="{{ $tahun }}">
                                                {{ $tahun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex-grow-1" style="max-width: 200px;">
                                    <select id="filterbulan" class="form-select form-select-sm">
                                        <option value="">--Pilih Bulan--</option>
                                        <option value="Januari">Januari</option>
                                        <option value="Februari">Februari</option>
                                        <option value="Maret">Maret</option>
                                        <option value="April">April</option>
                                        <option value="Mei">Mei</option>
                                        <option value="Juni">Juni</option>
                                        <option value="Juli">Juli</option>
                                        <option value="Agustus">Agustus</option>
                                        <option value="September">September</option>
                                        <option value="Oktober">Oktober</option>
                                        <option value="November">November</option>
                                        <option value="Desember">Desember</option>
                                    </select>
                                </div>

                                <div class="d-flex align-items-center">
                                    <button id="exportExcel" class="btn btn-success btn-sm d-flex align-items-center gap-1">
                                        <i class="bi bi-file-earmark-excel"></i>
                                        <span>Export Excel</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped d-none table-sm small" id="table1">
                                <thead>
                                    <tr>
                                        <th data-sortable="false">No</th>
                                        <th>Nama Pengunjung</th>
                                        <th class="d-none">No Telepon</th>
                                        <th class="d-none">Alamat</th>
                                        <th>Asal Instansi</th>
                                        <th>Tanggal Kunjungan</th>
                                        <th>Unit Tujuan</th>
                                        <th class="d-none">Jumlah Tamu</th>
                                        <th class="d-none">Tujuan Kunjungan</th>
                                        <th class="d-none">Foto Pengunjung</th>
                                        <th class="d-none">Tanda Tangan</th>
                                        <th class="text-center" data-sortable="false">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($kunjungans as $item)
                                        <tr>
                                            <td></td>
                                            <td>{{ $item->nama_pengunjung }}</td>
                                            <td class="d-none">{{ $item->nomor_telepon }}</td>
                                            <td class="d-none">{{ $item->alamat }}</td>
                                            <td>{{ $item->instansi_asal }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->locale('id')->isoFormat('D MMMM Y') }}
                                            </td>

                                            <td>
                                                {{ $item->unit->nama_unit ?? '-' }}
                                            </td>
                                            <td class="d-none">
                                                {{ implode(', ', array_map('trim', explode(',', $item->nama_tamu))) }}
                                            </td>
                                            <td class="d-none">{{ $item->tujuan_kunjungan }}</td>
                                            <td class="d-none" data-export="{{ asset('storage/' . $item->swafoto) }}">
                                            </td>
                                            <td class="d-none" data-export="{{ asset('storage/' . $item->signature) }}">
                                            </td>

                                            <td class="d-flex justify-content-center gap-2">
                                                <span class="badge bg-primary fs-6 px-2 py-2" role="button"
                                                    data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}"
                                                    title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </span>

                                                <span class="badge bg-danger fs-6 px-2 py-2" role="button"
                                                    data-bs-toggle="modal" data-bs-target="#hapusModal{{ $item->id }}"
                                                    title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted">
                                                Belum ada data kunjungan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @foreach ($kunjungans as $item)
                            <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content shadow-lg rounded-4">

                                        {{-- HEADER --}}
                                        <div class="modal-header bg-primary text-white">

                                            <div class="d-flex align-items-center gap-3">
                                                <img src="/home-assets/img/Logo_bnn.png" width="60">

                                                <div class="lh-sm">
                                                    <div class="fw-bold" style="font-size: 15px; letter-spacing: .3px;">
                                                        BADAN NARKOTIKA NASIONAL PROVINSI SULAWESI TENGGARA
                                                    </div>
                                                    <div style="font-size: 13px; font-weight: 500;">
                                                        Laporan Data Kunjungan Tamu
                                                    </div>
                                                </div>
                                            </div>

                                            <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>

                                        {{-- BODY --}}
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-md-4 d-flex">
                                                    <div class="card border-0 shadow-sm w-100 d-flex flex-column">
                                                        <div
                                                            class="card-header bg-light fw-bold text-center py-2 border-bottom">
                                                            DATA PENGUNJUNG
                                                        </div>
                                                        <div class="card-body d-flex flex-column text-center p-2">
                                                            <img src="{{ $item->swafoto ? asset('storage/' . $item->swafoto) : asset('storage/swafoto/foto_1766039957_eKo44ryg.jpg/') }}"
                                                                class="img-fluid rounded mb-2"
                                                                style="max-height:220%; object-fit: contain;">

                                                            <div class="fw-bold lh-sm">
                                                                {{ $item->nama_pengunjung }}
                                                            </div>

                                                            <small class="text-muted">
                                                                {{ $item->instansi_asal }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-8 d-flex">
                                                    <div class="card border-0 shadow-sm w-100">
                                                        <div
                                                            class="card-header bg-light fw-bold text-center py-2 border-bottom">
                                                            DETAIL KUNJUNGAN
                                                        </div>
                                                        <div class="card-body p-0 mb-2">
                                                            <table class="table table-sm mb-0 lh-sm">
                                                                <tr>
                                                                    <th style="width:35%">Unit Tujuan
                                                                    </th>
                                                                    <td>{{ $item->unit->nama_unit ?? '-' }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Tujuan Kunjungan</th>
                                                                    <td>{{ $item->tujuan_kunjungan }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Alamat</th>
                                                                    <td>{{ $item->alamat }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Jumlah Tamu</th>
                                                                    <td>
                                                                        <div class="fw-semibold">
                                                                            {{ $item->jumlah_tamu }} orang
                                                                        </div>

                                                                        @if ($item->nama_tamu)
                                                                            <div class="mt-2">
                                                                                <small
                                                                                    class="text-muted d-block mb-1">Daftar
                                                                                    Tamu:</small>

                                                                                <ol class="mb-0 ps-3">
                                                                                    @foreach (explode(',', $item->nama_tamu) as $nama)
                                                                                        <li>{{ trim($nama) }}</li>
                                                                                    @endforeach
                                                                                </ol>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Tanggal</th>
                                                                    <td>
                                                                        {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->isoFormat('D MMMM Y, HH:mm') }}
                                                                        WITA
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>No HP</th>
                                                                    <td>{{ $item->nomor_telepon }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Tanda Tangan</th>
                                                                    <td>
                                                                        @if ($item->signature)
                                                                            <img src="{{ $item->signature ? asset('storage/' . $item->signature) : asset('storage/signature/default.png/') }}"
                                                                                class="signature-img">
                                                                        @else
                                                                            <span class="text-muted">-</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- FOOTER --}}
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                    onclick="downloadModalImage('{{ $item->id }}')">
                                                    <i class="bi bi-image"></i> Download Gambar
                                                </button>
                                                <button class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                                    Tutup
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Hapus Data --}}
                            <div class="modal fade" id="hapusModal{{ $item->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title text-danger">
                                                <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-center">
                                            <p class="mb-0 fw-semibold">Yakin ingin menghapus data ini?</p>
                                            <small class="text-muted">
                                                Data yang dihapus tidak dapat dikembalikan.
                                            </small>
                                        </div>

                                        <div class="modal-footer justify-content-center">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>

                                            <form action="{{ route('datatamu.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    @endsection

    <script>
        function downloadModalImage(id) {
            const originalModal = document.querySelector('#detailModal' + id + ' .modal-content');

            // 🔥 CLONE modal biar bebas dari bootstrap
            const clone = originalModal.cloneNode(true);

            // 🔥 WRAPPER SEMENTARA
            const wrapper = document.createElement('div');
            wrapper.style.position = 'fixed';
            wrapper.style.top = '-9999px';
            wrapper.style.left = '-9999px';
            wrapper.style.background = '#fff';
            wrapper.style.padding = '20px';
            wrapper.style.width = '900px'; // biar konsisten lebar
            wrapper.appendChild(clone);

            document.body.appendChild(wrapper);

            // 🔥 HAPUS SEMUA LIMIT SCROLL
            clone.style.maxHeight = 'none';
            clone.style.height = 'auto';
            clone.style.overflow = 'visible';

            clone.querySelectorAll('*').forEach(el => {
                el.style.maxHeight = 'none';
                el.style.overflow = 'visible';
            });

            // 🔥 HILANGKAN FOOTER
            const footer = clone.querySelector('.modal-footer');
            if (footer) footer.remove();

            setTimeout(() => {
                html2canvas(clone, {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    windowWidth: clone.scrollWidth,
                    windowHeight: clone.scrollHeight
                }).then(canvas => {

                    const link = document.createElement('a');
                    link.download = 'data-kunjungan-' + id + '.png';
                    link.href = canvas.toDataURL('image/png');
                    link.click();

                    // 🔥 HAPUS CLONE
                    document.body.removeChild(wrapper);
                });
            }, 500);
        }
    </script>

    <style>
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            border-bottom: 3px solid #e9ecef;
        }

        .table td {
            font-weight: 500;
            border-bottom: 3px solid #e9ecef;
        }

        .signature-img {
            max-width: 180px;
            max-height: 200px;
            object-fit: contain;
            border: 1px dashed #dee2e6;
            border-radius: 6px;
            background: #fff;
        }
    </style>
