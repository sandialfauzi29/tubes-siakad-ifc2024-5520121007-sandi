<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Jadwal;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $krs = Krs::with(['mahasiswa', 'jadwal.mataKuliah', 'jadwal.dosen'])
            ->latest()
            ->paginate(10);

        return view('krs.index', compact('krs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $jadwals = Jadwal::with(['mataKuliah', 'dosen'])->get();

        return view('krs.create', compact('mahasiswas', 'jadwals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'jadwal_id'    => 'required|exists:jadwals,id',
        ]);

        Krs::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'jadwal_id'    => $request->jadwal_id,
        ]);

        return redirect()->route('krs.index')
            ->with('success', 'KRS berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Krs $krs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Krs $krs)
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $jadwals = Jadwal::with(['mataKuliah', 'dosen'])->get();

        return view('krs.edit', compact('krs', 'mahasiswas', 'jadwals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Krs $krs)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'jadwal_id'    => 'required|exists:jadwals,id',
        ]);

        $krs->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'jadwal_id'    => $request->jadwal_id,
        ]);

        return redirect()->route('krs.index')
            ->with('success', 'KRS berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Krs $krs)
    {
        $krs->delete();

        return redirect()->route('krs.index')
            ->with('success', 'KRS berhasil dihapus.');
    }
}