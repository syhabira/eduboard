<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function siswa(Request $request)
    {
        $query = Siswa::with([
            'jurusan',
            'tahunAjar',
            'activeKelasDetail.kelas',
        ])->select(['id', 'nama', 'jenis_kelamin', 'jurusan_id', 'tahun_ajar_id']);

        if ($search = $request->input('search')) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        if ($jurusanId = $request->input('jurusan_id')) {
            $query->where('jurusan_id', $jurusanId);
        }

        if ($kelasId = $request->input('kelas_id')) {
            $query->whereHas('kelasDetails', function ($q) use ($kelasId) {
                $q->where('status', 'aktif')->where('kelas_id', $kelasId);
            });
        }

        $siswas = $query->orderBy('nama')->paginate(12)->withQueryString();
        $jurusans = Jurusan::select('id', 'nama_jurusan')->orderBy('nama_jurusan')->get();
        $kelas = Kelas::select('id', 'nama_kelas')->orderBy('nama_kelas')->get();

        return view('portal.siswa', compact('siswas', 'jurusans', 'kelas'));
    }
}
