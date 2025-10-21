@extends('app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3 mb-4">Dashboard</h1>

    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                         <div class="p-3 bg-primary bg-opacity-10 rounded-3">
                            <i class="bi bi-person-video3 fs-2 text-primary"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-muted text-uppercase mb-1">Total Dosen</h6>
                        <h4 class="fw-bold mb-0">12</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                     <div class="flex-shrink-0 me-3">
                         <div class="p-3 bg-success bg-opacity-10 rounded-3">
                            <i class="bi bi-file-earmark-pdf fs-2 text-success"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-muted text-uppercase mb-1">Total Materi PDF</h6>
                        <h4 class="fw-bold mb-0">34</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase mb-2">Jurusan</h6>
                    <h4 class="fw-bold mb-0">5</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase mb-2">Program Studi</h6>
                    <h4 class="fw-bold mb-0">8</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase mb-2">Matakuliah</h6>
                    <h4 class="fw-bold mb-0">20</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0">Aktivitas Terbaru</h5>
            <p class="text-muted mb-0 small">Log unggahan materi oleh admin prodi</p>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <tbody>
                        <!-- Data dummy aktivitas -->
                        <tr>
                            <td class="align-middle" width="50px">
                                <div class="p-2 bg-info bg-opacity-10 rounded-3 text-center">
                                    <i class="bi bi-file-earmark-arrow-up fs-4 text-info"></i>
                                </div>
                            </td>
                            <td class="align-middle">
                                <div class="fw-bold">Materi Algoritma</div>
                                <div class="text-muted small">
                                    <span>Oleh: Admin Prodi</span> | <span>Prodi: Informatika</span>
                                </div>
                            </td>
                            <td class="text-end text-muted align-middle">2024-06-01 10:00</td>
                        </tr>
                        <tr>
                            <td class="align-middle" width="50px">
                                <div class="p-2 bg-info bg-opacity-10 rounded-3 text-center">
                                    <i class="bi bi-file-earmark-arrow-up fs-4 text-info"></i>
                                </div>
                            </td>
                            <td class="align-middle">
                                <div class="fw-bold">Materi Basis Data</div>
                                <div class="text-muted small">
                                    <span>Oleh: Admin Prodi</span> | <span>Prodi: Sistem Informasi</span>
                                </div>
                            </td>
                            <td class="text-end text-muted align-middle">2024-06-01 09:30</td>
                        </tr>
                        <!-- ...tambahkan data dummy lain jika perlu... -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection