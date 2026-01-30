<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TandaTangan extends Model
{
    use HasFactory;

    protected $fillable = ['pimpinan_id', 'pengajuan_id', 'file_ttd'];

    public function pimpinan()
    {
        return $this->belongsTo(User::class, 'pimpinan_id');
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
