@extends('layouts.public')

@section('title', 'Temukan Lowongan Kerja Pangandaran')

@section('content')

    <section class="container my-4">
        <div class="row g-4">

            <!-- KIRI: FILTER + REKOMENDASI -->
            <div class="col-lg-4">

                <!-- Filter Loker -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Filter Loker Lain</h6>

                        <div class="mb-3">
                            <label class="form-label small">Kategori</label>
                            <select class="form-select">
                                <option>Semua Kategori</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Pendidikan Terakhir</label>
                            <select class="form-select">
                                <option>Pendidikan Terakhir</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Tempat Loker</label>
                            <select class="form-select">
                                <option>Tempat Loker</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Rekomendasi Loker -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Rekomendasi Loker Lain</h6>

                        <!-- Item -->
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="border rounded p-2 text-muted">
                                <i class="bi bi-briefcase fs-4"></i>
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-1">Software Engineer</h6>
                                <small class="text-muted d-block">
                                    Cimahi, Jawa Barat
                                </small>
                                <small class="text-muted">
                                    Full-time · Diunggah 1 bulan lalu
                                </small>
                            </div>

                            <a href="detailLoker.html"
                                class="btn-sm btn-apply d-flex align-items-center gap-2 justify-content-center">
                                <i class="bi bi-lightning-charge-fill"></i>
                                Lamar
                            </a>
                        </div>

                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="border rounded p-2 text-muted">
                                <i class="bi bi-vector-pen fs-4"></i>
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-1">UI/UX Designer</h6>
                                <small class="text-muted d-block">
                                    Pangandaran, Jawa Barat
                                </small>
                                <small class="text-muted">
                                    Part-time · 1 minggu lalu
                                </small>
                            </div>

                            <a href="detailLoker.html"
                                class="btn-sm btn-apply d-flex align-items-center gap-2 justify-content-center">
                                <i class="bi bi-lightning-charge-fill"></i>
                                Lamar
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4 profile-card">
                    <div class="card-body">
                        <div class="row align-items-center profile-header">

                            <!-- Foto -->
                            <div class="col-md-3 text-center mb-3 mb-md-0">
                                <img src="https://images.pexels.com/photos/6148385/pexels-photo-6148385.jpeg"
                                    class="rounded-circle img-fluid profile-avatar" alt="Foto Profil">
                            </div>

                            <!-- Detail -->
                            <div class="col-md-6 profile-info">
                                <h5 class="fw-bold mb-1">Arya Wiguna</h5>
                                <p class="text-muted mb-2">Frontend Developer</p>

                                <div class="small text-muted">
                                    <div><i class="bi bi-envelope"></i> arya@email.com</div>
                                    <div><i class="bi bi-telephone"></i> 0812 3456 7890</div>
                                    <div><i class="bi bi-geo-alt"></i> Pangandaran, Jawa Barat</div>
                                </div>
                            </div>

                            <!-- Action -->
                            <div class="col-md-3 profile-action">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil"></i> Edit Profil
                                </a>
                            </div>

                        </div>

                        <hr>

                        <!-- Info Tambahan -->
                        <div class="row profile-meta">
                            <div class="col-md-4">
                                <small class="text-muted d-block">Pendidikan</small>
                                <span class="fw-semibold">S1 Teknik Informatika</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Pengalaman</small>
                                <span class="fw-semibold">2 Tahun</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Total Lamaran</small>
                                <span class="fw-semibold">12 Lamaran</span>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="fw-bold mb-0">Lamaran Saya</h5>

                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm">
                                    <option>Semua</option>
                                    <option>Terkirim</option>
                                    <option>Direview</option>
                                </select>

                                <input type="text" class="form-control form-control-sm"
                                    placeholder="Cari posisi atau perusahaan">
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Posisi</th>
                                        <th>Perusahaan</th>
                                        <th>Tanggal Lamar</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-semibold">Frontend Developer</td>
                                        <td>Laik Biru</td>
                                        <td>28 Januari 2025</td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary">
                                                Terkirim
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-sm btn-outline-primary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="fw-semibold">UI/UX Designer</td>
                                        <td>Bokima Yon</td>
                                        <td>05 Januari 2025</td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning">
                                                Direview
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-sm btn-outline-primary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
