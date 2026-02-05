@extends('layouts.public')

@section('title', $about ? $about->title : 'Tentang Kami')
@section('hero')
@section('hero_title', 'Tentang Kami')
@section('hero_subtitle', 'Informasi Perusahaan Kami')
@endsection
@section('content')
<style>
    /* Global Page Styling */
    .about-wrapper {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        color: #2d3436;
        line-height: 1.8;
        background-color: #f8f9fa;
        padding: 50px 20px;
        min-height: 100vh;
    }

    .about-card {
        max-width: 900px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        padding: 40px;
    }

    /* Header Section */
    .about-header {
        text-align: center;
        margin-bottom: 40px;
        border-bottom: 2px solid #edf2f7;
        padding-bottom: 30px;
    }

    .about-header h1 {
        font-size: 2.5rem;
        color: #1a365d;
        margin-bottom: 15px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .about-description {
        font-size: 1.15rem;
        color: #4a5568;
        max-width: 700px;
        margin: 0 auto;
    }

    /* Vision & Mission Grid */
    .vm-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-top: 40px;
    }

    .vm-item {
        background: #f1f5f9;
        padding: 25px;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }

    .vm-item:hover {
        transform: translateY(-5px);
        background: #e2e8f0;
    }

    .vm-item h2 {
        color: #2b6cb0;
        font-size: 1.4rem;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Icon simple menggunakan CSS */
    .vm-item h2::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 24px;
        background: #3182ce;
        margin-right: 12px;
        border-radius: 4px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .vm-grid {
            grid-template-columns: 1fr;
        }

        .about-header h1 {
            font-size: 2rem;
        }
    }

    .empty-data {
        text-align: center;
        padding: 100px 0;
        color: #a0aec0;
    }
</style>

<div class="about-wrapper">
    <div class="about-card">
        @if ($about)
            <div class="about-header">
                <h1>{{ $about->title }}</h1>
                <div class="about-description">
                    <p>{{ $about->description }}</p>
                </div>
            </div>

            <div class="vm-grid">
                @if ($about->vision)
                    <div class="vm-item">
                        <h2>Visi</h2>
                        <p>{{ $about->vision }}</p>
                    </div>
                @endif

                @if ($about->mission)
                    <div class="vm-item">
                        <h2>Misi</h2>
                        <p>{{ $about->mission }}</p>
                    </div>
                @endif
            </div>
        @else
            <div class="empty-data">
                <p>Informasi profil perusahaan belum tersedia.</p>
            </div>
        @endif
    </div>
</div>
@endsection
