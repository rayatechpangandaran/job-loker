@extends('layouts.public')

@section('title', 'Temukan Lowongan Kerja Pangandaran')

@section('content')


    <!-- HERO SEARCH -->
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


    <section class="container my-5">
        <div class="row g-4">

            <!-- LEFT : APPLY CARD -->
            <div class="col-lg-8">

                <div class="apply-card shadow-sm">

                    <!-- HEADER JOB -->
                    <div class="apply-header d-flex align-items-center gap-3">
                        <img src="https://upload.wikimedia.org/wikipedia/id/5/5c/LogoMieGacoan.png" class="company-logo"
                            alt="Logo">

                        <div>
                            <h4 class="fw-bold mb-1">Office Boy</h4>
                            <div class="text-muted">Lest Blue Pangandaran</div>
                            <small class="text-muted">
                                Pangandaran • Full Time
                            </small>
                        </div>
                    </div>

                    <hr>

                    <!-- FORM -->
                    <form class="mt-3">

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP / WhatsApp</label>
                            <input type="number" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload CV</label>
                            <input type="file" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Pengalaman Kerja</label>
                            <textarea class="form-control" rows="4" placeholder="Tuliskan pengalaman singkat kamu"></textarea>
                        </div>

                        <button type="submit" class="btn-apply-full">
                            <i class="bi bi-lightning-charge-fill"></i>
                            Lamar Cepat Sekarang
                        </button>

                    </form>

                </div>
            </div>

            <!-- RIGHT : JOB LIST -->
            <div class="col-lg-4">

                <div class="card shadow-sm rounded-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Lowongan Terbaru</h6>
                        <hr>
                        <ul class="list-unstyled job-mini-list">
                            <li>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Logo_Indomaret.png">
                                <div>
                                    <a href="#">Kasir</a>
                                    <small>Indomaret • Full Time</small>
                                </div>
                            </li>
                            <li>
                                <img src="https://upload.wikimedia.org/wikipedia/id/5/5c/LogoMieGacoan.png">
                                <div>
                                    <a href="#">Waiters</a>
                                    <small>Gacoan • Part Time</small>
                                </div>
                            </li>
                            <li>
                                <img
                                    src="https://idalamat.com/images/addresses/649722-honda-ahass-z787-semarang-jawa-tengah.jpg">
                                <div>
                                    <a href="#">Mekanik</a>
                                    <small>Honda AHASS</small>
                                </div>
                            </li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
