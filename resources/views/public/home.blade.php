@extends('layouts.public')

@section('title', 'Temukan Lowongan Kerja Pangandaran')

@section('content')


    <section class="container my-5">
        <div class="card about-card shadow-sm">
            <div class="row g-0 align-items-center">

                <div class="col-md-7 p-4">

                    <p class="text-danger fw-semibold mb-1">
                        Sulit cari kerja? Atau usaha kamu sepi pelamar?
                    </p>

                    <h3 class="fw-bold mt-2">
                        Buka & Cari Lowongan Kerja<br>
                        Sekaligus Promosi UMKM
                    </h3>

                    <p class="text-muted mt-3">
                        Platform ini mempertemukan <strong>UMKM, CV, PT, Hotel, dan pelaku usaha</strong>
                        dengan <strong>pencari kerja yang siap langsung melamar</strong>,
                        tanpa ribet dan tanpa biaya mahal.
                    </p>

                    <p class="text-muted">
                        Pasang lowongan, promosikan usaha, dan temukan kandidat terbaik
                        dalam satu tempat yang mudah diakses siapa saja.
                    </p>
                    <div class="benefit-list mt-3">
                        <div class="benefit-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Pendaftaran Gratis
                        </div>
                        <div class="benefit-item">
                            <i class="bi bi-lightning-charge-fill"></i>
                            Website Mudah Digunakan
                        </div>
                        <div class="benefit-item">
                            <i class="bi bi-shop"></i>
                            Cocok untuk UMKM
                        </div>
                        <div class="benefit-item">
                            <i class="bi bi-briefcase-fill"></i>
                            Cocok untuk Pencari Kerja
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-3">
                        <a href="#" class="btn-post-job">
                            <span class="icon">
                                <i class="bi bi-megaphone"></i>
                            </span>
                            <span class="text">Pasang Lowongan</span>
                        </a>
                        <a href="#lowongan" class="btn-search-job">
                            <span class="icon">
                                <i class="bi bi-search"></i>
                            </span>
                            <span class="text">Cari Lowongan</span>
                        </a>

                    </div>


                </div>

                <div class="col-md-5">
                    <div id="aboutCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                        <div class="carousel-indicators custom-indicators">
                            <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="0"
                                class="active"></button>
                            <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner h-100">
                            <div class="carousel-item active h-100">
                                <img src="https://images.pexels.com/photos/7709240/pexels-photo-7709240.jpeg"
                                    class="d-block w-100 h-100 object-fit-cover" alt="">
                            </div>
                            <div class="carousel-item h-100">
                                <img src="https://images.pexels.com/photos/3184436/pexels-photo-3184436.jpeg"
                                    class="d-block w-100 h-100 object-fit-cover" alt="">
                            </div>
                            <div class="carousel-item h-100">
                                <img src="https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg"
                                    class="d-block w-100 h-100 object-fit-cover" alt="">
                            </div>
                        </div>

                        <!-- BUTTON PREV -->
                        <button class="carousel-control-prev custom-carousel-btn" type="button"
                            data-bs-target="#aboutCarousel" data-bs-slide="prev">
                            <i class="bi bi-chevron-left"></i>
                        </button>

                        <!-- BUTTON NEXT -->
                        <button class="carousel-control-next custom-carousel-btn" type="button"
                            data-bs-target="#aboutCarousel" data-bs-slide="next">
                            <i class="bi bi-chevron-right"></i>
                        </button>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="container my-4">
        <div class="text-center mb-3">
            <h5 class="fw-bold">Mitra Perusahaan</h5>
            <p class="text-muted small">
                Dipercaya oleh UMKM, Hotel, CV, dan Perusahaan Lokal
            </p>
        </div>


        <div class="row justify-content-center g-3">

            <div class="col-6 col-md-3 col-lg-2">
                <div class="mitra-card">
                    <div class="mitra-logo">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyAsgNzsmXwJnTsLpfBLfTf5was32lA45Jhg&s">
                    </div>
                    <p>Krisna Beach Hotel Pangandaran</p>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="mitra-card">
                    <div class="mitra-logo">
                        <img src="https://idalamat.com/images/addresses/649722-honda-ahass-z787-semarang-jawa-tengah.jpg">
                    </div>
                    <p>Honda Netral Jaya</p>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="mitra-card">
                    <div class="mitra-logo">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWbtThQ2xox-NCDqrAs6k0gVmgOLxL6Pj-GQ&s">
                    </div>
                    <p>UMKM Bakmi Mon Pangandaran</p>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="mitra-card">
                    <div class="mitra-logo">
                        <img src="https://mms.img.susercontent.com/fda02ebff9b9c366641403487cc27888_tn">
                    </div>
                    <p>Coffe Sasuga Bakmi</p>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="mitra-card">
                    <div class="mitra-logo">
                        <img
                            src="https://upload.wikimedia.org/wikipedia/id/thumb/5/5c/LogoMieGacoan.png/250px-LogoMieGacoan.png">
                    </div>
                    <p>Gacoan Pangandaran</p>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="mitra-card">
                    <div class="mitra-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Logo_Indomaret.png">
                    </div>
                    <p>PT Indomart</p>
                </div>
            </div>

        </div>
    </section>
    <!-- HERO SEARCH -->
    <section class="container my-4" id="lowongan">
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

            <!-- JOB LIST -->
            <div class="col-lg-9">

                <!-- JOB ITEM -->
                <div class="card job-card mb-3 shadow-sm">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <!-- KIRI: LOGO + INFO -->
                        <div class="d-flex gap-3">
                            <img src="https://upload.wikimedia.org/wikipedia/id/thumb/5/5c/LogoMieGacoan.png/250px-LogoMieGacoan.png"
                                class="job-logo" alt="Logo">
                            <div>
                                <h6 class="fw-bold mb-1">Gacoan Pangandaran</h6>
                                <small class="text-muted">Waiters</small><br>
                                <small class="text-muted">Full Time • Diunggah 1 minggu yang lalu</small>
                            </div>
                        </div>
                        <!-- KANAN / BAWAH -->
                        <div class="mt-3 mt-md-0">
                            <a href="{{ route('lamaranDetail') }}"
                                class="btn-apply d-flex align-items-center gap-2 justify-content-center">
                                <i class="bi bi-lightning-charge-fill"></i>
                                Lamar Cepat
                            </a>
                        </div>
                    </div>
                </div>


                <div class="card job-card mb-3 shadow-sm">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <!-- KIRI: LOGO + INFO -->
                        <div class="d-flex gap-3">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Logo_Indomaret.png"
                                class="job-logo" alt="Logo">
                            <div>
                                <h6 class="fw-bold mb-1">PT Indomart</h6>
                                <small class="text-muted">Kasir</small><br>
                                <small class="text-muted">Full Time • Diunggah 1 minggu yang lalu</small>
                            </div>
                        </div>
                        <!-- KANAN / BAWAH -->
                        <div class="mt-3 mt-md-0">
                            <a href="{{ route('lamaranDetail') }}"
                                class="btn-apply d-flex align-items-center gap-2 justify-content-center">
                                <i class="bi bi-lightning-charge-fill"></i>
                                Lamar Cepat
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card job-card mb-3 shadow-sm">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <!-- KIRI: LOGO + INFO -->
                        <div class="d-flex gap-3">
                            <img src="https://idalamat.com/images/addresses/649722-honda-ahass-z787-semarang-jawa-tengah.jpg"
                                class="job-logo" alt="Logo">
                            <div>
                                <h6 class="fw-bold mb-1">PT Honda Ahas</h6>
                                <small class="text-muted">Mekanik</small><br>
                                <small class="text-muted">Full Time • Diunggah 1 minggu yang lalu</small>
                            </div>
                        </div>
                        <!-- KANAN / BAWAH -->
                        <div class="mt-3 mt-md-0">
                            <a href="{{ route('lamaranDetail') }}"
                                class="btn-apply d-flex align-items-center gap-2 justify-content-center">
                                <i class="bi bi-lightning-charge-fill"></i>
                                Lamar Cepat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- AWAS JANGAN DIRUSAK YA INI SECTION BAGIAN ARTIKEL HEHE -->

    <section class="container my-5">
        <div class="row g-4">
            <div class="col-lg-6">
                <div id="artikelCarousel" class="carousel slide shadow-sm rounded-4 overflow-hidden"
                    data-bs-ride="carousel">

                    <div class="carousel-inner">

                        @forelse ($carouselArtikel as $i => $artikel)
                            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $artikel->thumbnail) }}" class="d-block w-100"
                                    alt="{{ $artikel->title }}" style="height: 580px">

                                <div class="carousel-caption text-start">
                                    <h5 class="fw-bold">{{ $artikel->title }}</h5>

                                    <a href="{{ route('public.articles.show', $artikel->slug) }}"
                                        class="btn btn-sm btn-light">
                                        Baca Artikel
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="carousel-item active">
                                <img src="https://via.placeholder.com/800x400" class="d-block w-100">
                                <div class="carousel-caption">
                                    <p>Belum ada artikel</p>
                                </div>
                            </div>
                        @endforelse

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

            <div class="col-lg-6">
                <div class="card shadow-sm rounded-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Artikel Terbaru</h6>

                        <ul class="list-unstyled">
                            @forelse ($artikelTerbaru as $artikel)
                                <li class="d-flex gap-3 mb-3">

                                    <img src="{{ asset('storage/' . $artikel->thumbnail) }}" height="80px"
                                        width="80px" class="rounded">

                                    <div class="flex-grow-1">
                                        <a href="{{ route('public.articles.show', $artikel->slug) }}"
                                            class="fw-semibold d-block text-dark text-decoration-none">
                                            {{ $artikel->title }}
                                        </a>

                                        <small class="text-muted d-block mb-1">
                                            {{ $artikel->created_at->diffForHumans() }}
                                        </small>

                                        {{-- INFO LIKE & BOOKMARK (READ ONLY) --}}
                                        <div class="d-flex gap-3 text-muted small"
                                            title="Login untuk menyukai atau menyimpan artikel">
                                            <span>
                                                <i class="fas fa-thumbs-up"></i>
                                                {{ $artikel->likes_count }}
                                            </span>

                                            <span>
                                                <i class="fas fa-bookmark"></i>
                                                {{ $artikel->bookmarks_count }}
                                            </span>
                                            <span>
                                                <i class="fas fa-eye"></i>
                                                {{ number_format($artikel->views) }}x Dilihat
                                            </span>
                                        </div>
                                    </div>

                                </li>
                            @empty
                                <li class="text-muted">Belum ada artikel</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>


        </div>
    </section>

@endsection
