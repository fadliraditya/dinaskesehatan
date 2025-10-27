<?php

namespace App\Http\Controllers;

use App\Models\DataKesehatan;
use Illuminate\Http\Request;

class KesehatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_kesehatans = DataKesehatan::all();
        return view('pegawai.index', compact('data_kesehatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:16|unique:pegawai',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:50',
            'riwayat_penyakit' => 'nullable|string|max:50',
            'vaksinasi_ke' => 'nullable|string|max:50',
            'hasil_pemeriksaan' => 'nullable|string|max:50'
        ]);

        DataKesehatan::create($request->all());
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
                public function show(DataKesehatan $data_kesehatan)
    {
        return view('pegawai.show', compact('data_kesehatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DataKesehatan $data_kesehatan)
    {
        return view('pegawai.edit', compact('data_kesehatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, Pegawai $pegawai)
    // {
    //     $request->validate([
    //         'nik' => 'required|string|max:16|unique:pegawai,nik,' . $pegawai->id,
    //         'nama' => 'required|string|max:100',
    //         'j' => 'nullable|string|max:50',
    //         'divisi' => 'nullable|string|max:50',
    //         'alamat' => 'nullable|string',
    //         'telepon' => 'nullable|string|max:15',
    //         'email' => 'nullable|email',
    //         'tanggal_lahir' => 'nullable|date',
    //         'jenis_kelamin' => 'nullable|in:L,P'
    //     ]);

    //     $pegawai->update($request->all());
    //     return redirect()->route('pegawai   .index')->with('success', 'Data pegawai berhasil diperbarui.');
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DataKesehatan $data_kesehatan)
    {
        $data_kesehatan->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}
