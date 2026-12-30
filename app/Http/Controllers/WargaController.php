<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\ProgramBantuan;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Warga::with(['riwayatBantuan.programBantuan']);
        
        // Fitur pencarian
        if ($request->filled('search')) {
            $query->where('nama', 'LIKE', '%'.$request->search.'%')
                  ->orWhere('nik', 'LIKE', '%'.$request->search.'%');
        }
        
        // Filter program
        if ($request->filled('program')) {
            $query->whereHas('riwayatBantuan.programBantuan', function($q) use ($request) {
                $q->where('nama_program', $request->program);
            });
        }
        
        // Filter status
        if ($request->filled('status')) {
            $query->whereHas('riwayatBantuan', function($q) use ($request) {
                $q->where('status', $request->status);
            });
        }
        
        $wargas = $query->paginate(10);
        $programs = ProgramBantuan::all();
        
        return view('warga.index', compact('wargas', 'programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('warga.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|size:16|unique:wargas',
            'nama' => 'required|string|max:100',
            'rt_rw' => 'required|string|max:20',
            'dusun' => 'nullable|string|max:50',
            'desa' => 'nullable|string|max:50',
        ]);

        Warga::create($validated);
        
        return redirect()->route('warga.index')
                         ->with('success', 'Data warga berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Warga $warga)
    {
        $warga->load('riwayatBantuan.programBantuan');
        return view('warga.show', compact('warga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Warga $warga)
    {
        return view('warga.edit', compact('warga'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'nik' => 'required|string|size:16|unique:wargas,nik,'.$warga->id,
            'nama' => 'required|string|max:100',
            'rt_rw' => 'required|string|max:20',
            'dusun' => 'nullable|string|max:50',
            'desa' => 'nullable|string|max:50',
        ]);

        $warga->update($validated);
        
        return redirect()->route('warga.index')
                         ->with('success', 'Data warga berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warga $warga)
    {
        // Cek apakah warga memiliki riwayat bantuan
        if ($warga->riwayatBantuan()->count() > 0) {
            return redirect()->route('warga.index')
                             ->with('error', 'Warga tidak dapat dihapus karena memiliki riwayat bantuan!');
        }
        
        $warga->delete();
        return redirect()->route('warga.index')
                         ->with('success', 'Data warga berhasil dihapus!');
    }
}