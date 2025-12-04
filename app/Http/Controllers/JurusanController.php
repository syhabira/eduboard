<?php

namespace App\Http\Controllers;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $jurusans = Jurusan::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_jurusan', 'like', "%{$search}%")
                      ->orWhere('nama_jurusan', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('jurusan.index', compact('jurusans', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('jurusan.addjurusan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validateData = $request->validate([
            'kode_jurusan' => 'required|string|unique:jurusans,kode_jurusan',
            'nama_jurusan' => 'required|string',
            ]);
         Jurusan::create($validateData);
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil ditambahkan.'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jurusan = Jurusan::with(['kelas.tahunAjar'])->findOrFail($id);

        $kelas = $jurusan->kelas()
            ->with(['tahunAjar'])
            ->withCount([
                'kelasDetails as active_members_count' => function ($query) {
                    $query->where('status', 'aktif');
                },
            ])
            ->get();

        $siswas = $jurusan->siswas()
            ->with(['activeKelasDetail.kelas', 'tahunAjar'])
            ->get();

        return view('jurusan.show', [
            'jurusan' => $jurusan,
            'kelas' => $kelas,
            'siswas' => $siswas,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit(string $id)
    {
         $jurusans =Jurusan::findOrFail($id);
         return view('jurusan.edit',compact('jurusans'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $jurusans = Jurusan::findOrFail($id);
            $validateData = $request->validate([
            'kode_jurusan' => 'required|string|unique:jurusans,kode_jurusan,' . $jurusans->id,
            'nama_jurusan' => 'required|string',
        ]);

    // Update data
    $jurusans->update($validateData);
    return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diperbarui.'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $jurusans =Jurusan::findOrFail($id);
    $jurusans->delete();
    return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil dihapus.');
    }
}
