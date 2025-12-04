<?php

namespace App\Http\Controllers;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusans = Jurusan::all();
        return view('jurusan.index', compact('jurusans'));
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
        //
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
