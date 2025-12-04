<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;
     protected $fillable = [
        'nisn',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'jurusan_id',
        'tahun_ajar_id',
        'foto_path',
    ];

     public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    // Relasi ke Tahun Ajar (FK: tahun_ajar_id)
    public function tahunAjar()
    {
        return $this->belongsTo(TahunAjar::class);
    }

    // Riwayat kelas siswa (1 siswa punya banyak kelas_detail)
    public function kelasDetails()
    {
        return $this->hasMany(KelasDetail::class);
    }

    // Relasi untuk kelas aktif saat ini
    public function activeKelasDetail()
    {
        return $this->hasOne(KelasDetail::class)->where('status', 'aktif');
    }

}
