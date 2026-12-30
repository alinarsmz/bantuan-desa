<?php

namespace App\Http\Controllers;

use App\Models\ProgramBantuan;
use Illuminate\Http\Request;

class ProgramBantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programs = ProgramBantuan::all();
        return view('program.index', compact('programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('program.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string|max:100',
            'tahap' => 'required|string|max:50',
            'tahun' => 'required|integer|min:2000|max:' . date('Y') + 1,
        ]);

        ProgramBantuan::create($validated);

        return redirect()->route('program.index')
                         ->with('success', 'Program bantuan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProgramBantuan $program)
    {
        $program->load('riwayatBantuan.warga');
        return view('program.show', compact('program'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProgramBantuan $program)
    {
        return view('program.edit', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProgramBantuan $program)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string|max:100',
            'tahap' => 'required|string|max:50',
            'tahun' => 'required|integer|min:2000|max:' . date('Y') + 1,
        ]);

        $program->update($validated);

        return redirect()->route('program.index')
                         ->with('success', 'Program bantuan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProgramBantuan $program)
    {
        // Cek apakah program sudah digunakan di riwayat bantuan
        if ($program->riwayatBantuan()->count() > 0) {
            return redirect()->route('program.index')
                             ->with('error', 'Program bantuan tidak dapat dihapus karena sudah digunakan!');
        }

        $program->delete();

        return redirect()->route('program.index')
                         ->with('success', 'Program bantuan berhasil dihapus!');
    }

    /**
     * Get program by year (API)
     */
    public function getByYear($year)
    {
        $programs = ProgramBantuan::where('tahun', $year)->get();
        return response()->json($programs);
    }

    /**
     * Get all programs (API)
     */
    public function getAll()
    {
        $programs = ProgramBantuan::all();
        return response()->json($programs);
    }
}