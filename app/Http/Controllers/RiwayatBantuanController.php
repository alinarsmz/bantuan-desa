<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\ProgramBantuan;
use App\Models\RiwayatBantuan;
use Illuminate\Http\Request;

class RiwayatBantuanController extends Controller
{
    public function index(Warga $warga)
    {
        $riwayat = $warga->riwayatBantuan()->with('programBantuan')->get();
        return view('riwayat.index', compact('warga', 'riwayat'));
    }

    public function create(Request $request)
{
    $wargas = Warga::all();
    $programs = ProgramBantuan::all();
    $selectedWarga = $request->warga_id ?? null;
    
    return view('riwayat.create', compact('wargas', 'programs', 'selectedWarga'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warga_id' => 'required|exists:wargas,id',
            'program_bantuan_id' => 'required|exists:program_bantuans,id',
            'status' => 'required|in:Sudah Diterima,Belum Diterima',
            'tanggal_penerimaan' => 'nullable|date',
        ]);

        RiwayatBantuan::create($validated);
        
        return redirect()->route('warga.index')
                         ->with('success', 'Riwayat bantuan berhasil ditambahkan!');
    }

    public function toggleStatus(RiwayatBantuan $riwayat)
    {
        $riwayat->status = $riwayat->status == 'Sudah Diterima' ? 'Belum Diterima' : 'Sudah Diterima';
        $riwayat->tanggal_penerimaan = $riwayat->status == 'Sudah Diterima' ? now() : null;
        $riwayat->save();
        
        return response()->json(['success' => true]);
    }

    public function destroy(RiwayatBantuan $riwayat)
    {
        $riwayat->delete();
        return redirect()->back()->with('success', 'Riwayat bantuan dihapus!');
    }
}