@extends('layouts.public')

@section('title', 'Temukan Lowongan Kerja Pangandaran')

@section('content')
    <div class="container my-5 d-flex justify-content-center">
        <div class="card shadow" style="width: 22rem;">
            <div class="card-body text-center">
                <!-- Foto Profil -->
                <img src="{{ Auth::user()->avatar }}" class="rounded-circle mb-3" width="100" height="100" alt="Avatar">

                <!-- Nama -->
                <h5 class="card-title">{{ Auth::user()->nama }}</h5>

                <!-- Email -->
                <p class="card-text text-muted">{{ Auth::user()->email }}</p>

                <hr>

                <!-- Info tambahan bisa ditambahin -->
                <p class="text-secondary mb-3">Login dengan Google</p>

                <!-- Logout -->
                <a href="{{ route('logout') }}" class="btn btn-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>
    <section class="container my-5">
        <div class="row g-4">

            <!-- CAROUSEL -->
            <div class="col-lg-8">
                <div id="artikelCarousel" class="carousel slide article-carousel shadow-sm rounded-4 overflow-hidden"
                    data-bs-ride="carousel">

                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <img src="https://images.pexels.com/photos/33935830/pexels-photo-33935830.jpeg"
                                class="d-block w-100">
                            <div class="carousel-caption text-start">
                                <h5 class="fw-bold">Tips Melamar Kerja yang Benar</h5>
                                <p class="small">Panduan singkat agar lolos seleksi</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img src="https://images.pexels.com/photos/6794966/pexels-photo-6794966.jpeg"
                                class="d-block w-100">
                            <div class="carousel-caption text-start">
                                <h5 class="fw-bold">UMKM Lokal Buka Lowongan</h5>
                                <p class="small">Peluang kerja terbaru di Pangandaran</p>
                            </div>
                        </div>

                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#artikelCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#artikelCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>

                </div>
            </div>

            <!-- LIST ARTIKEL -->
            <div class="col-lg-4">
                <div class="card shadow-sm rounded-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Artikel Terbaru</h6>

                        <ul class="list-unstyled article-list">
                            <ul class="list-unstyled article-list">

                                <li class="d-flex gap-3 mb-3">
                                    <img src="https://images.pexels.com/photos/7310202/pexels-photo-7310202.jpeg"
                                        class="article-thumb" alt="">
                                    <div class="article-content">
                                        <a href="#" class="article-title">
                                            Cara Membuat CV Menarik
                                        </a>
                                        <p class="article-excerpt">
                                            Tips singkat membuat CV profesional agar cepat dilirik HRD.
                                        </p>
                                        <small class="text-muted">2 hari lalu</small>
                                    </div>
                                </li>

                                <li class="d-flex gap-3 mb-3">
                                    <img src="https://images.pexels.com/photos/7942132/pexels-photo-7942132.jpeg"
                                        class="article-thumb" alt="">
                                    <div class="article-content">
                                        <a href="#" class="article-title">
                                            Lowongan Hotel & Pariwisata
                                        </a>
                                        <p class="article-excerpt">
                                            Daftar lowongan terbaru sektor hotel, travel, dan pariwisata.
                                        </p>
                                        <small class="text-muted">5 hari lalu</small>
                                    </div>
                                </li>

                                <li class="d-flex gap-3">
                                    <img src="https://images.pexels.com/photos/3801439/pexels-photo-3801439.jpeg"
                                        class="article-thumb" alt="">
                                    <div class="article-content">
                                        <a href="#" class="article-title">
                                            UMKM Cari Admin & Kasir
                                        </a>
                                        <p class="article-excerpt">
                                            Peluang kerja di UMKM sekitar untuk posisi admin dan kasir.
                                        </p>
                                        <small class="text-muted">1 minggu lalu</small>
                                    </div>
                                </li>

                            </ul>
                    </div>
                </div>
            </div>


        </div>
    </section>

@endsection
