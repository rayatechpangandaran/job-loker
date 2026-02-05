@extends('admin_usaha.layouts.app')

@section('title', 'Lowongan Kerja')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin_usaha.lowongan.index') }}">Lowongan Kerja</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Lowongan Kerja</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Detail Lowongan Kerja</h4>
                        <p class="card-description text-muted">Informasi lengkap lowongan kerja</p>
                        <h3>Nama Lowongan : Kasir Indomart</h3>
                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <p><strong>Status: </strong>supaya bahasa indonesia foro
                                    <span class="badge bg-success">Aktif</span>
                                </p>
                                <p><strong>Tanggal Kadaluarsa:</strong></p>
                                <p><strong>Dibuat:</strong></p>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card tale-bg">
                <div class="card-people mt-auto">
                    <img src="{{ asset('assets/skydash/images/dashboard/people.svg') }}" alt="people">
                    <div class="weather-info">
                        <div class="d-flex">
                            <div>
                                <h2 class="mb-0 font-weight-normal"><i class="icon-sun me-2"></i>31<sup>C</sup></h2>
                            </div>
                            <div class="ms-2">
                                <h4 class="location font-weight-normal">Chicago</h4>
                                <h6 class="font-weight-normal">Illinois</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 grid-margin transparent">
            <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                    <div class="card card-tale">
                        <div class="card-body">
                            <p class="mb-4">Gaji Minimum</p>
                            <p class="fs-30 mb-2">Rp.</p>
                            <p>per Bulan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                    <div class="card card-dark-blue">
                        <div class="card-body">
                            <p class="mb-4">Gaji Maksimun</p>
                            <p class="fs-30 mb-2">Rp.</p>
                            <p>perBulan</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                    <div class="card card-light-blue">
                        <div class="card-body">
                            <p class="mb-4">Tipe Pekerjaan</p>
                            <p class="fs-30 mb-2">Full Time</p>
                            <p>Full Time</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 stretch-card transparent">
                    <div class="card card-light-danger">
                        <div class="card-body">
                            <p class="mb-4">Lokasi</p>
                            <p class="fs-30 mb-2">Pangandaran</p>
                            <p>detail lokasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-primary">Deskripsi</h4>
                    <p class="card-description"> Deskripsi Pekerjaan </p>
                    <p class="text-lowercase"> lorem ipsum dolor sit amet, consectetur mod tempor incididunt ut labore et
                        dolore magna aliqua. </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Persyaratan</h4>
                    <p class="card-description"> Persyaratan Kerja</code>
                    </p>
                    <ul class="list-ticked">
                        <li>Lorem ipsum dolor sit amet</li>
                        <li>Consectetur adipiscing elit</li>
                        <li>Integer molestie lorem at massa</li>
                        <li>Facilisis in pretium nisl aliquet</li>
                        <li>Nulla volutpat aliquam velit></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
