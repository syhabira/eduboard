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
    public function index(Request $request)
    {
        $search = $request->query('search');

        $kelas = Kelas::with(['tahunAjar', 'jurusan'])
            ->withCount([
                'kelasDetails as active_members_count' => function ($query) {
                    $query->where('status', 'aktif');
                },
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_kelas', 'like', "%{$search}%")
                      ->orWhere('level_kelas', 'like', "%{$search}%")
                      ->orWhereHas('jurusan', function ($sub) use ($search) {
                          $sub->where('nama_jurusan', 'like', "%{$search}%")
                              ->orWhere('kode_jurusan', 'like', "%{$search}%");
                      })
                      ->orWhereHas('tahunAjar', function ($sub) use ($search) {
                          $sub->where('nama_tahun', 'like', "%{$search}%")
                              ->orWhere('kode_tahun', 'like', "%{$search}%");
                      });
                });
            })
            ->get();

        return view('kelas.index', compact('kelas', 'search'));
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
        $kelas = Kelas::with(['tahunAjar', 'jurusan'])->findOrFail($id);
        $members = $kelas->kelasDetails()
            ->with(['siswa.jurusan', 'tahunAjar'])
            ->latest()
            ->get();

        return view('kelas.show', compact('kelas', 'members'));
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
