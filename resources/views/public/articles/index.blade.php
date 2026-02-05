@extends('layouts.public')
@section('title', 'Artikel Lowongna Kerja & Berita Pangandaran')
@section('content')

@section('hero')
@section('hero_title', 'Artikel')
@section('hero_subtitle', 'Artikel dan Berita Pangandaran')
@endsection
{{-- ================= HERO HEADER ================= --}}
<section class="bg-light border-bottom">
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-lg-8 mb-3 mb-lg-0">
            <h1 class="fw-bold display-6 mb-2">
                Artikel & Berita Terbaru
            </h1>
            <p class="text-muted mb-0">
                Temukan informasi terbaru, terpopuler, dan paling banyak dibaca hari ini.
            </p>
        </div>

        <div class="col-lg-4">
            <form action="{{ route('public.articles.index') }}" method="GET">
                <div class="input-group shadow-sm">
                    <input type="text" name="q" class="form-control" placeholder="Cari artikel..."
                        value="{{ request('q') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= FILTER TABS ================= --}}
    <div class="mt-4 overflow-auto">
        <ul class="nav nav-pills gap-2 flex-nowrap">
            <li class="nav-item">
                <a href="{{ route('public.articles.index') }}"
                    class="nav-link {{ request('filter') === null ? 'active' : '' }}">
                    <i class="fas fa-list"></i> Semua Artikel
                </a>
            </li>
            @auth
                <li class="nav-item">
                    <a href="{{ route('public.articles.index', ['filter' => 'liked']) }}"
                        class="nav-link {{ request('filter') === 'liked' ? 'active' : '' }}">
                        <i class="fas fa-heart text-danger"></i> {{ $userLikedArticles->count() }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('public.articles.index', ['filter' => 'bookmarked']) }}"
                        class="nav-link {{ request('filter') === 'bookmarked' ? 'active' : '' }}">
                        <i class="fas fa-bookmark text-warning"></i> {{ $userBookmarkedArticles->count() }}
                    </a>
                </li>
            @endauth
        </ul>
    </div>
</div>
</section>

{{-- ================= CONTENT ================= --}}
<div class="container my-5">
<div class="row g-4">

    {{-- ================= LIST ARTIKEL ================= --}}
    <div class="col-lg-8 order-lg-1 order-2">
        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        @if ($article->thumbnail)
                            <img src="{{ asset('storage/' . $article->thumbnail) }}" class="card-img-top"
                                style="height:180px;object-fit:cover">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold mb-2">
                                <a href="{{ route('public.articles.show', $article->slug) }}"
                                    class="text-dark text-decoration-none">
                                    {{ $article->title }}
                                </a>
                            </h6>

                            <p class="text-muted small mb-2">
                                <i class="fas fa-user"></i>
                                {{ $article->author->nama ?? 'Admin' }}
                                ·
                                <i class="fas fa-calendar"></i>
                                {{ $article->created_at->diffForHumans() }}
                            </p>

                            <p class="text-muted small flex-grow-1">
                                {{ Str::limit(strip_tags($article->content), 100) }}
                            </p>

                            {{-- Statistik like/bookmark/view --}}
                            <div class="d-flex gap-2 flex-wrap justify-content-start mb-2">
                                <span><i class="fas fa-heart text-danger"></i>
                                    {{ $article->likes_count ?? 0 }}</span>
                                <span><i class="fas fa-bookmark text-warning"></i>
                                    {{ $article->bookmarks_count ?? 0 }}</span>
                                <span><i class="fas fa-eye"></i> {{ number_format($article->views) }}</span>
                            </div>

                            {{-- Tombol Baca Selengkapnya --}}
                            <a href="{{ route('public.articles.show', $article->slug) }}"
                                class="btn btn-sm btn-outline-primary w-100 text-center">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="fas fa-newspaper fa-2x mb-3"></i>
                    <p>Tidak ada artikel ditemukan</p>
                </div>
            @endforelse
        </div>

        {{-- ===== PAGINATION ===== --}}
        <div class="mt-5 d-flex justify-content-center">
            {{ $articles->withQueryString()->links() }}
        </div>
    </div>

    {{-- ================= SIDEBAR ================= --}}
    <div class="col-lg-4 order-lg-2 order-1">
        <div class="sticky-wrapper">
            <div class="card shadow-sm border-0 sticky-sidebar mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-fire text-danger"></i> Artikel Populer</h6>
                    <ul class="list-unstyled mb-0">
                        @foreach ($artikelPopuler as $populer)
                            <li class="d-flex gap-3 mb-3">
                                @if ($populer->thumbnail)
                                    <img src="{{ asset('storage/' . $populer->thumbnail) }}" width="100"
                                        class="rounded">
                                @endif
                                <div class="flex-grow-1">
                                    <a href="{{ route('public.articles.show', $populer->slug) }}"
                                        class="fw-semibold text-dark d-block text-decoration-none">
                                        {{ Str::limit($populer->title, 55) }}
                                    </a>
                                    <small class="text-muted d-block mt-1">
                                        <i class="fas fa-heart text-danger"></i> {{ $populer->likes_count }}
                                        · <i class="fas fa-bookmark text-warning"></i>
                                        {{ $populer->bookmarks_count }}
                                        · <i class="fas fa-eye"></i> {{ number_format($populer->views) }}
                                    </small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

{{-- ================= CUSTOM RESPONSIVE ================= --}}
@push('styles')
<style>
    /* Sticky sidebar desktop */
    @media (min-width: 992px) {
        .sticky-wrapper {
            position: relative;
        }

        .sticky-sidebar {
            position: sticky;
            top: 90px;
            /* jarak dari top */
        }
    }

    /* Mobile */
    @media (max-width: 991.98px) {
        .sticky-sidebar {
            position: relative !important;
            top: auto !important;
            margin-top: 20px;
        }
    }


    /* Search input + button tetap sejajar */
    .input-group input.form-control {
        flex: 1 1 auto;
        min-width: 0;
    }

    .input-group button.btn {
        flex: 0 0 auto;
        padding: 0.375rem 0.75rem;
        font-size: 0.9rem;
    }

    /* Tabs scrollable horizontal di mobile */
    .nav-pills.flex-nowrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
    }

    .nav-pills.flex-nowrap::-webkit-scrollbar {
        height: 6px;
    }

    .nav-pills.flex-nowrap::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 3px;
    }

    .nav-pills.flex-nowrap li {
        white-space: nowrap;
    }


    /* Tambahan visual tabs aktif */
    .nav-pills .nav-link.active {
        font-weight: 600;
        background-color: #0d6efd;
        color: #fff;
    }
</style>
@endpush
@endsection
