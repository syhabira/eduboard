<?php

namespace App\Http\Controllers;
use App\Models\TahunAjar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class TahunAjarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $tahunajar = TahunAjar::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_tahun', 'like', "%{$search}%")
                      ->orWhere('nama_tahun', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('tahunajar.index', compact('tahunajar', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
        return view ('tahunajar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validateData = $request->validate([
            'kode_tahun' => 'required|string|unique:tahun_ajars,kode_tahun',
            'nama_tahun' => 'required|string',
            ]);
         DB::transaction(function () use ($validateData) {
             TahunAjar::query()->update(['is_active' => false]);
             TahunAjar::create(array_merge($validateData, ['is_active' => true]));
         });
        return redirect()->route('tahunajar.index')->with('success', 'Tahun ajar berhasil ditambahkan.'); 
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
         $tahunajar =TahunAjar::findOrFail($id);
         return view('tahunajar.edit',compact('tahunajar'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $tahunajar = TahunAjar::findOrFail($id);
            $validateData = $request->validate([
            'kode_tahun' => 'required|string|unique:tahun_ajars,kode_tahun,' . $tahunajar->id,
            'nama_tahun' => 'required|string',
        ]);

    // Update data
    $tahunajar->update($validateData);
    return redirect()->route('tahunajar.index')->with('success', 'Tahun ajar berhasil diperbarui.'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $tahunajar =TahunAjar::findOrFail($id);
    $tahunajar->delete();
    return redirect()->route('tahunajar.index')->with('success', 'Tahun ajar berhasil dihapus.');
    }

    /**
     * Set a specific tahun ajar as the only active one (AJAX friendly).
     */
    public function setActive(TahunAjar $tahunajar): JsonResponse
    {
        DB::transaction(function () use ($tahunajar) {
            TahunAjar::where('is_active', true)->update(['is_active' => false]);
            $tahunajar->update(['is_active' => true]);
        });

        return response()->json([
            'message' => 'Tahun ajar berhasil diaktifkan.',
            'active_id' => $tahunajar->id,
        ]);
    }
}
