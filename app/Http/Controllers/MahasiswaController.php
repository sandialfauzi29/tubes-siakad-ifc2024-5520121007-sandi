<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->paginate(10);

        return view('mahasiswa-data.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa-data.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'npm'       => 'required|unique:mahasiswas,npm',
            'nama'      => 'required',
            'email'     => 'required|email|unique:mahasiswas,email',
            'prodi'     => 'required',
            'semester'  => 'required|numeric',
            'alamat'    => 'nullable',
        ]);

        Mahasiswa::create([
            'npm'       => $request->npm,
            'nama'      => $request->nama,
            'email'     => $request->email,
            'prodi'     => $request->prodi,
            'semester'  => $request->semester,
            'alamat'    => $request->alamat,
        ]);

        return redirect()->route('mahasiswa-data.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswaDatum)
    {
        return view('mahasiswa-data.show', [
            'mahasiswa' => $mahasiswaDatum
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswaDatum)
    {
        return view('mahasiswa-data.edit', [
            'mahasiswa' => $mahasiswaDatum
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswaDatum)
    {
        $request->validate([
            'npm'       => 'required|unique:mahasiswas,npm,' . $mahasiswaDatum->id,
            'nama'      => 'required',
            'email'     => 'required|email|unique:mahasiswas,email,' . $mahasiswaDatum->id,
            'prodi'     => 'required',
            'semester'  => 'required|numeric',
            'alamat'    => 'nullable',
        ]);

        $mahasiswaDatum->update([
            'npm'       => $request->npm,
            'nama'      => $request->nama,
            'email'     => $request->email,
            'prodi'     => $request->prodi,
            'semester'  => $request->semester,
            'alamat'    => $request->alamat,
        ]);

        return redirect()->route('mahasiswa-data.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function dashboard()
{
    $mahasiswa = Mahasiswa::where('email', auth()->user()->email)->first();

    return view('mahasiswa.dashboard', compact('mahasiswa'));
}
    public function destroy(Mahasiswa $mahasiswaDatum)
    {
        $mahasiswaDatum->delete();

        return redirect()->route('mahasiswa-data.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}