<?php

namespace App\Http\Controllers;

use App\Models\KelasDetail;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjar;
use Illuminate\Http\Request;

class DetailKelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelasDetails = KelasDetail::with(['siswa', 'kelas', 'tahunAjar'])
            ->orderByDesc('created_at')
            ->get();

        return view('detailkelas.index', compact('kelasDetails'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $kelas = Kelas::all();
        $tahunajar = TahunAjar::all();

        return view('detailkelas.create', compact('siswas', 'kelas', 'tahunajar'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($validatedData['status'] === 'aktif') {
            KelasDetail::where('siswa_id', $validatedData['siswa_id'])
                ->where('status', 'aktif')
                ->update(['status' => 'nonaktif']);
        }

        KelasDetail::create($validatedData);

        return redirect()->route('detailkelas.index')->with('success', 'Detail kelas berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kelasDetail = KelasDetail::findOrFail($id);
        $siswas = Siswa::all();
        $kelas = Kelas::all();
        $tahunajar = TahunAjar::all();

        return view('detailkelas.edit', compact('kelasDetail', 'siswas', 'kelas', 'tahunajar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelasDetail = KelasDetail::findOrFail($id);

        $validatedData = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($validatedData['status'] === 'aktif') {
            KelasDetail::where('siswa_id', $validatedData['siswa_id'])
                ->where('status', 'aktif')
                ->where('id', '!=', $kelasDetail->id)
                ->update(['status' => 'nonaktif']);
        }

        $kelasDetail->update($validatedData);

        return redirect()->route('detailkelas.index')->with('success', 'Detail kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelasDetail = KelasDetail::findOrFail($id);
        $kelasDetail->delete();

        return redirect()->route('detailkelas.index')->with('success', 'Detail kelas berhasil dihapus.');
    }
}
