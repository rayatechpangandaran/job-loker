<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    protected $table = 'tb_lamaran';

    protected $fillable = [
        'lowongan_id','pelamar_id','status','cv','catatan'
    ];

    public function lowongan() {
        return $this->belongsTo(Lowongan::class, 'lowongan_id', 'id');
    }

    public function pelamar() {
        return $this->belongsTo(User::class, 'pelamar_id', 'user_id');
    }
}
