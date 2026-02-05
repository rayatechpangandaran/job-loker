@extends('layouts.public')

@section('title', 'Temukan Lowongan Kerja Pangandaran')

@section('content')

    <section class="container my-4">
        <div class="hero text-center shadow-sm">
            <h4 class="fw-bold mb-4">Cari Lowongan Pekerjaan</h4>
            <div class="row g-2 justify-content-center">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Posisi Lowongan, keyword">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" placeholder="Lokasi">
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn-search">
                        <i class="bi bi-briefcase"></i>
                        Cari Lowongan
                    </button>
                </div>
            </div>
        </div>
    </section>


    <!--LOKER -->
    <section class="container my-4">
        <div class="row">

            <!-- FILTER -->
            <aside class="col-lg-3 mb-3">
                <div class="card filter-card">
                    <div class="card-body">
                        <label>Kategori</label>
                        <select class="form-select mb-3">
                            <option>Semua Kategori</option>
                        </select>

                        <label>Pendidikan</label>
                        <select class="form-select mb-3">
                            <option>Minimal Pendidikan</option>
                        </select>

                        <label>Gaji</label>
                        <select class="form-select mb-3">
                            <option>Kisaran Gaji</option>
                        </select>

                        <label>Tipe</label>
                        <select class="form-select">
                            <option>Semua Tipe</option>
                        </select>
                    </div>
                </div>
            </aside>

            <!-- JOB DETAIL -->
            <div class="col-lg-9">

                <div class="card job-detail-card shadow-sm mb-4">
                    <div class="card-body">

                        <div class="job-header d-flex flex-column flex-md-row gap-3 align-items-md-center mb-4">
                            <img src="https://upload.wikimedia.org/wikipedia/id/thumb/5/5c/LogoMieGacoan.png/250px-LogoMieGacoan.png"
                                class="job-logo-lg" alt="Logo">

                            <div class="flex-grow-1">
                                <h4 class="fw-bold mb-1">Waiters</h4>
                                <div class="text-muted mb-1">Gacoan Pangandaran</div>
                                <small class="text-muted">
                                    Pangandaran, Jawa Barat • Full Time
                                </small>
                            </div>
                        </div>
                        <small class="text-muted">• Diposting 1 minggu lalu</small>
                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <small class="text-muted">Gaji</small>
                                <div class="fw-semibold">Rp 2.500.000 – Rp 3.000.000</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Pendidikan</small>
                                <div class="fw-semibold">Minimal SMA / SMK</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Pengalaman</small>
                                <div class="fw-semibold">Fresh Graduate</div>
                            </div>
                        </div>

                        <h6 class="fw-bold">Deskripsi Pekerjaan</h6>
                        <p class="text-muted">
                            Bertanggung jawab melayani pelanggan, menjaga kebersihan area kerja,
                            serta memastikan pelayanan berjalan dengan baik dan ramah.
                        </p>

                        <h6 class="fw-bold mt-3">Kualifikasi</h6>
                        <ul class="text-muted">
                            <li>Pria / Wanita usia maksimal 28 tahun</li>
                            <li>Berpenampilan rapi dan komunikatif</li>
                            <li>Bersedia bekerja shift</li>
                        </ul>

                        <h6 class="fw-bold mt-3">Lokasi Kerja</h6>
                        <p class="text-muted mb-0">
                            Jl. Pantai Barat No.12, Pangandaran, Jawa Barat
                        </p>
                        <hr>
                        <div class="job-action text-end mt-4">
                            <button class="btn-save me-2">
                                <i class="bi bi-bookmark"></i>
                            </button>
                            <a href="{{ route('applyNow') }}" class="btn-apply-lg">
                                <i class="bi bi-lightning-charge-fill"></i>
                                Lamar Sekarang
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection
