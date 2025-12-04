<?php

namespace App\Http\Controllers;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\TahunAjar;
use App\Models\KelasDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with([
            'jurusan',
            'tahunAjar',
            'activeKelasDetail.kelas',
        ]);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        if ($jurusanId = $request->input('jurusan_id')) {
            $query->where('jurusan_id', $jurusanId);
        }

        if ($kelasId = $request->input('kelas_id')) {
            $query->whereHas('kelasDetails', function ($q) use ($kelasId) {
                $q->where('status', 'aktif')->where('kelas_id', $kelasId);
            });
        }

        $siswaCount = (clone $query)->count();
        $jurusanCount = (clone $query)->whereNotNull('jurusan_id')->distinct()->count('jurusan_id');
        $latestSiswa = (clone $query)->orderByDesc('updated_at')->first();
        $lCount = (clone $query)->where('jenis_kelamin', 'L')->count();
        $pCount = (clone $query)->where('jenis_kelamin', 'P')->count();

        $siswas = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        $jurusans = Jurusan::all();
        $kelas = Kelas::with(['jurusan', 'tahunAjar'])->get();
        $tahunajar = TahunAjar::all();

        return view('siswa.index', compact(
            'siswas',
            'jurusans',
            'kelas',
            'tahunajar',
            'siswaCount',
            'jurusanCount',
            'latestSiswa',
            'lCount',
            'pCount'
        ));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        $tahunajar = TahunAjar::all();
        $kelas = Kelas::with(['jurusan', 'tahunAjar'])->get();

        return view('siswa.create', compact('jurusans', 'tahunajar', 'kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nisn' => 'required|string|unique:siswas,nisn',
            'nama' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'jurusan_id' => 'required|exists:jurusans,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
            'foto' => 'nullable|image|max:2048',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        if ($request->hasFile('foto')) {
            $validateData['foto_path'] = $request->file('foto')->store('fotos', 'public');
        }
        unset($validateData['foto']);

        $kelasId = data_get($validateData, 'kelas_id');
        unset($validateData['kelas_id']);

        $siswa = Siswa::create($validateData);

        if ($kelasId) {
            KelasDetail::create([
                'siswa_id' => $siswa->id,
                'kelas_id' => $kelasId,
                'tahun_ajar_id' => $validateData['tahun_ajar_id'],
                'status' => 'aktif',
            ]);
        }

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $siswa = Siswa::with([
            'jurusan',
            'tahunAjar',
            'kelasDetails.kelas',
            'kelasDetails.tahunAjar',
            'activeKelasDetail.kelas',
        ])->findOrFail($id);

        $kelas = Kelas::with(['jurusan', 'tahunAjar'])->get();
        $tahunajar = TahunAjar::all();

        return view('siswa.show', compact('siswa', 'kelas', 'tahunajar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $jurusans = Jurusan::all();
        $tahunajar = TahunAjar::all();

        return view('siswa.edit', compact('siswa', 'jurusans', 'tahunajar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $validateData = $request->validate([
            'nisn' => 'required|string|unique:siswas,nisn,' . $siswa->id,
            'nama' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'jurusan_id' => 'required|exists:jurusans,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($siswa->foto_path) {
                Storage::disk('public')->delete($siswa->foto_path);
            }
            $validateData['foto_path'] = $request->file('foto')->store('fotos', 'public');
        }
        unset($validateData['foto']);

        $siswa->update($validateData);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }

    public function moveClass(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
        ]);

        KelasDetail::where('siswa_id', $siswa->id)
            ->where('status', 'aktif')
            ->update(['status' => 'nonaktif']);

        KelasDetail::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $validated['kelas_id'],
            'tahun_ajar_id' => $validated['tahun_ajar_id'],
            'status' => 'aktif',
        ]);

        return redirect()->route('siswa.show', $siswa->id)->with('success', 'Siswa berhasil dipindahkan ke kelas baru.');
    }
}
