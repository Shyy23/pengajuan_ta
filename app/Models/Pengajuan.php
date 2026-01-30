<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'mahasiswa_id',
        'user_id',
        'nama_perusahaan',
        'alamat_perusahaan',
        'status',
        'catatan_revisi',
        'file_surat',
    ];

    // Mahasiswa utama pengaju
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    // Semua mahasiswa yang terkait dengan pengajuan (termasuk pengaju utama dan anggota tambahan)
    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'pengajuan_id');
    }
}
