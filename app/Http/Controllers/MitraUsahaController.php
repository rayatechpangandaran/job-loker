<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MitraUsaha;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MitraUsahaController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_bisnis_usaha'      => 'required|string|max:255',
                'jenis_usaha'            => 'required',
                'nama_penanggung_jawab'  => 'required|string|max:255',
                'email'                  => 'required|email|unique:mitra_usaha,email',
                'no_wa'                  => 'required',
                'alamat_lengkap'         => 'required',
                'kota'                   => 'required',
                'bidang_usaha'           => 'required',
                'jml_karyawan'           => 'required',
                'nib'                    => 'nullable',
                'bukti_usaha'            => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            $buktiPath = $request->file('bukti_usaha')->store('bukti-usaha', 'public');

            MitraUsaha::create([
                'nama_bisnis_usaha'     => $request->nama_bisnis_usaha,
                'deskripsi_perusahaan'  => '-',
                'jenis_usaha'           => $request->jenis_usaha,
                'nama_penanggung_jawab' => $request->nama_penanggung_jawab,
                'email'                 => $request->email,
                'no_wa'                 => $request->no_wa,
                'alamat_lengkap'        => $request->alamat_lengkap,
                'kota'                  => $request->kota,
                'bidang_usaha'          => $request->bidang_usaha,
                'jml_karyawan'          => $request->jml_karyawan,
                'nib'                   => $request->nib,
                'banner_logo_usaha'     => null,
                'bukti_usaha'           => $buktiPath,
                'is_verify'             => 0, 
            ]);

            return redirect()->route('home')
                ->with('success', 'Pendaftaran berhasil, akun sedang ditinjau, harap Tunggu Email masuk.');
        } catch (\Exception $e) {
             return redirect()->back()
                ->with('error', 'Pendaftaran Gagal, Email Sudah Terdaftar.');
        }
    }

}