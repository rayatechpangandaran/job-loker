<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraUsaha extends Model
{
    protected $table = 'mitra_usaha';
    protected $primaryKey = 'usaha_id';

    protected $fillable = [
        'nama_bisnis_usaha',
        'deskripsi_perusahaan',
        'jenis_usaha',
        'nama_penanggung_jawab',
        'email',
        'no_wa',
        'alamat_lengkap',
        'kota',
        'bidang_usaha',
        'jml_karyawan',
        'nib',
        'banner_logo_usaha',
        'bukti_usaha',
        'is_verify'
    ];
}