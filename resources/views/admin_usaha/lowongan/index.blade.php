@extends('admin_usaha.layouts.app')

@section('title', 'Lowongan Kerja')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Lowongan Kerja</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Data Lowongan Kerja</h4>
                    <a href="{{ route('admin_usaha.lowongan.create') }}" class="btn btn-primary btn-rounded btn-fw">Add <i
                            class="mdi mdi-book-plus"></i></a>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="text-primary">Judul Lowongan</th>
                                    <th class="text-primary"> Tipe Pekerjaan </th>
                                    <th class="text-primary"> Status </th>
                                    <th class="text-primary"> Settings <i class="mdi mdi-sort-variant"></i> </th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($a = 1; $a <= 10; $a++)
                                    <tr>
                                        <td class="py-1">
                                            <h6>Kasir Indomart</h6>
                                        </td>
                                        <td>
                                            <code>Full Time</code>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">Draft</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin_usaha.lowongan.detail') }}"
                                                class="btn btn-sm btn-inverse-info btn-fw">
                                                <i class="mdi mdi-information"></i> Detail
                                            </a>
                                            <a href="" class="btn btn-sm btn-inverse-warning btn-fw">
                                                <i class="mdi mdi-tooltip-edit"></i> Edit
                                            </a>
                                            <a href="" class="btn btn-sm btn-inverse-success btn-fw">
                                                <i class="mdi mdi-briefcase-upload"></i> Publish
                                            </a>
                                            <a href="" class="btn btn-sm btn-inverse-danger btn-fw">
                                                <i class="mdi mdi-delete-sweep"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
