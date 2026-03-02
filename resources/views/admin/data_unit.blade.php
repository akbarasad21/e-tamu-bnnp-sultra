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
                        <h3>Halaman Data Unit Kerja</h3>
                        <p class="text-subtitle text-muted">Kelola dan Lihat Data Unit Kerja</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Data Unit</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                Daftar Data Unit Kerja BNNP Sultra
                            </div>
                            <div class="col-md-4 text-end px-3">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalTambahUnit">
                                    + Tambah Unit
                                </button>

                            </div>

                        </div>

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
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-x-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <table class="table table-striped table-sm" id="table2">
                            <thead>
                                <tr>
                                    <th data-sortable="false">No</th>
                                    <th>Nama Bidang</th>
                                    <th>Nama Koordinator Bidang</th>
                                    <th class="text-center" data-sortable="false">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($units as $unit)
                                    <tr>
                                        <td data-sortable="false"></td>
                                        <td>{{ $unit->nama_unit }}</td>
                                        <td>{{ $unit->nama_ketua }}</td>
                                        <td class="d-flex justify-content-center gap-2">
                                            <span class="badge bg-warning fs-6 px-2 py-2" role="button"
                                                data-bs-toggle="modal" data-bs-target="#modalEditUnit{{ $unit->id }}"><i
                                                    class="bi bi-pencil"></i>
                                            </span>

                                            <span class="badge bg-danger fs-6 px-2 py-2" role="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapusUnit{{ $unit->id }}"><i
                                                    class="bi bi-trash"></i>
                                            </span>
                                        </td>
                                    </tr>

                                    <!-- MODAL EDIT -->
                                    <div class="modal fade" id="modalEditUnit{{ $unit->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-md modal-dialog-centered">
                                            <div class="modal-content">

                                                <form action="{{ route('unit.update', $unit->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Unit Kerja</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Bidang</label>
                                                            <input type="text" name="nama_bidang" class="form-control"
                                                                value="{{ $unit->nama_unit }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Koordinator</label>
                                                            <input type="text" name="nama_koordinator"
                                                                class="form-control" value="{{ $unit->nama_ketua }}"
                                                                required>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-warning">Update</button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>

                                    {{-- MODAL HAPUS --}}
                                    <div class="modal fade" id="modalHapusUnit{{ $unit->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-md modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title text-danger">Hapus Data</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body text-center">
                                                    <p class="mb-0">
                                                        Yakin ingin menghapus<br>
                                                        <strong>{{ $unit->nama_unit }}</strong>?
                                                    </p>
                                                </div>

                                                <div class="modal-footer justify-content-center">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('unit.destroy', $unit->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">
                                                            Ya, Hapus
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <div class="modal fade" id="modalTambahUnit" tabindex="-1" aria-labelledby="modalTambahUnitLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTambahUnitLabel">Tambah Unit</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>

                        <form action="{{ route('unit.store') }}" method="POST">
                            @csrf

                            <div class="modal-body">

                                <div class="mb-3">
                                    <label for="nama_bidang" class="form-label">Nama Bidang</label>
                                    <input type="text" name="nama_bidang" id="nama_bidang" class="form-control"
                                        placeholder="Masukkan nama bidang" required>
                                </div>

                                <div class="mb-3">
                                    <label for="nama_koordinator" class="form-label">Nama Koordinator</label>
                                    <input type="text" name="nama_koordinator" id="nama_koordinator"
                                        class="form-control" placeholder="Masukkan nama koordinator" required>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    <style>
            /* Atur jarak "entries per page" */
            .dataTable-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .dataTable-top .dataTable-dropdown {
                display: flex;
                align-items: center;
                gap: 12px;
                /* ⬅️ jarak select & teks */
            }
        </style>

        
@endsection
