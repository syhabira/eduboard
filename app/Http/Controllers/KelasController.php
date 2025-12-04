<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\TahunAjar;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = Kelas::with(['tahunAjar', 'jurusan'])->get();

        return view('kelas.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tahunajar = TahunAjar::all();
        $jurusans = Jurusan::all();

        return view('kelas.create', compact('tahunajar', 'jurusans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_kelas' => 'required|string',
            'level_kelas' => 'required|in:X,XI,XII',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        Kelas::create($validatedData);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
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
        $kelas = Kelas::findOrFail($id);
        $tahunajar = TahunAjar::all();
        $jurusans = Jurusan::all();

        return view('kelas.edit', compact('kelas', 'tahunajar', 'jurusans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validatedData = $request->validate([
            'nama_kelas' => 'required|string',
            'level_kelas' => 'required|in:X,XI,XII',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        $kelas->update($validatedData);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
