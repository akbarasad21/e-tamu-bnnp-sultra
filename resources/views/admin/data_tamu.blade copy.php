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
                        <div class="container p-0 mb-3">
                            <h6>Filter Data Kunjungan</h6>
                            <div class="d-flex gap-2 flex-wrap">
                                <div class="flex-grow-1" style="max-width: 350px;">
                                    <select id="filterBidang" class="form-select form-select-sm">
                                        <option value="">--Pilih Bidang Unit--</option>
                                        @foreach ($units as $unit)
                                            <option value=" {{ $unit->nama_unit }}">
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
                        <table class="table table-striped table-sm small" id="table1">
                            <thead>
                                <tr>
                                    <th data-sortable="false">No</th>
                                    <th>Nama Pengunjung</th>
                                    <th>Asal Instansi</th>
                                    <th>Tanggal Kunjungan</th>
                                    <th>Unit Tujuan</th>
                                    <th>Jumlah Tamu</th>
                                    <th class="d-none">Tujuan Kunjungan</th>
                                    <th class="text-center" data-sortable="false">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kunjungans as $item)
                                    <tr>
                                        <td></td>
                                        <td>{{ $item->nama_pengunjung }}</td>
                                        <td>{{ $item->instansi_asal }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->locale('id')->isoFormat('D MMMM Y') }}
                                        </td>

                                        <td>
                                            {{ $item->unit->nama_unit ?? '-' }}
                                        </td>
                                        <td class="text-center">{{ $item->jumlah_tamu }}</td>
                                        <td class="d-none">{{ $item->tujuan_kunjungan }}</td>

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

                                    {{-- Modal Detail Data --}}
                                    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Kunjungan</h5>
                                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-4 text-center mb-3">
                                                            <img src="{{ asset('storage/' . $item->swafoto) }}"
                                                                class="img-fluid rounded border" style="max-height:250px">
                                                        </div>

                                                        <div class="col-md-8">
                                                            <strong>Tujuan Kunjungan</strong>
                                                            <p>{{ $item->tujuan_kunjungan }}</p>

                                                            <strong>Alamat</strong>
                                                            <p>{{ $item->alamat }}</p>

                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <strong>Kontak</strong>
                                                                    <p class="mb-0">No HP :
                                                                        {{ $item->nomor_telepon }}</p>
                                                                    <p>Email : {{ $item->email }}</p>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <strong>Tanda Tangan</strong><br>
                                                                   <img src="{{ $item->signature
                                                                        ? asset('storage/signature/' . $item->signature)
                                                                        : asset('storage/signature/ttd_1766063095_xffDimSf.png') }}"
                                                                         alt="Tanda Tangan"
                                                                        class="img-fluid"
                                                                        style="max-height:150px; max-width:180px;"
                                                                        
                                                                        >
                                                                    {{-- <img src="{{ asset('storage/' . $item->signature) }}" --}}
                                                                    

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                        Kembali
                                                    </button>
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
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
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

                                                    <form action="{{ route('datatamu.destroy', $item->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            Belum ada data kunjungan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    @endsection
