<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class, 'input_aspirasi_id', 'id')->latest('id');
    }

    /**
     * Status terakhir pengaduan. Jika belum ada tanggapan, statusnya Menunggu.
     */
    public function statusTerakhir(): string
    {
        return $this->aspirasi()->first()?->status ?? 'Menunggu';
    }
}
