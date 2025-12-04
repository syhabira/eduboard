<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KelasDetail extends Model
{
    use HasFactory;

    // Default: tabel "kelas_details"
    // Kalau nama tabel di migration beda, tulis:
    // protected $table = 'nama_tabel_kamu';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'tahun_ajar_id',
        'status', // contoh: 'aktif' / 'nonaktif'
    ];

    // Satu record kelas_detail milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Satu record kelas_detail milik satu kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Tahun ajar untuk riwayat kelas ini
    public function tahunAjar()
    {
        return $this->belongsTo(TahunAjar::class);
    }
}
