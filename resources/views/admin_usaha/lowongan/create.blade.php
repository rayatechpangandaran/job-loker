@extends('admin_usaha.layouts.app')

@section('title', 'Lowongan Kerja')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin_usaha.lowongan.index') }}">Lowongan Kerja</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Lowongan Kerja</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Lowongan Kerja</h4>
                    <p class="card-description text-danger">* Menandakan kolom wajib di isi</p>
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="usaha_id" value="">
                        <div class="form-group mb-3">
                            <label for="tipe_pekerjaan">Tipe Pekerjaan</label>
                            <select name="" class="form-select">
                                <option value="">Full Time</option>
                                <option value="">Part Time</option>
                                <option value="">Frelance</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="judul">Judul *</label>
                            <input type="text" name="judul" class="form-control" id="judul"
                                placeholder="Masukkan Judul Lowongan" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="deskripsi">Deskripsi *</label>
                            <textarea name="deskripsi" class="form-control" id="deskripsi" rows="4" placeholder="Masukkan Deskripsi Pekerjaan"
                                required></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="persyaratan">Persyaratan *</label>
                            <textarea name="persyaratan" class="form-control" id="persyaratan" rows="4" placeholder="Masukkan Persyaratan"
                                required></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="persyaratan">Minimal Pengalaman *</label>
                            <textarea name="persyaratan" class="form-control" id="persyaratan" rows="4"
                                placeholder="fresh graduate/pengalaman 1 tahun pada....." required></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="persyaratan">Pendidikan *</label>
                            <select name="" class="form-select">
                                <option value="">SMK</option>
                                <option value="">S1</option>
                                <option value="">D3</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="gaji_min">Gaji Minimum *</label>
                            <input type="number" name="gaji_min" class="form-control" id="gaji_min"
                                placeholder="Masukkan Gaji Minimum" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="gaji_max">Gaji Maksimum *</label>
                            <input type="number" name="gaji_max" class="form-control" id="gaji_max"
                                placeholder="Masukkan Gaji Maksimum" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa *</label>
                            <input type="date" name="tanggal_kadaluarsa" class="form-control" id="tanggal_kadaluarsa"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary me-2">Submit</button>
                        <a href="{{ route('admin_usaha.lowongan.index') }}" class="btn btn-light">Cancel</a>
                    </form>
                </div>
            </div>

        </div>
    @endsection
