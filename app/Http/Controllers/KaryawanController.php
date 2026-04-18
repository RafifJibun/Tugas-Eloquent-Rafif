<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // READ
    public function index(Request $request)
{
    $search = $request->get('search');
    
    $karyawan = \App\Models\Karyawan::when($search, function($query) use ($search) {
        $query->where('nama', 'like', "%$search%");
    })->get();

    return view('karyawan.index', compact('karyawan', 'search'));
}

    public function show()
    {
        return view('karyawan.tambah');
    }

    // CREATE
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required',
            'posisi' => 'required'
        ]);
    
        Karyawan::create([
            'nama' => $validatedData['nama'],
            'posisi' => $validatedData['posisi']
        ]);

        return redirect('/karyawan');
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        return view('karyawan.edit', ['karyawan' => $karyawan]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'posisi' => 'required'
        ]);
        
        $karyawan->update([
            'nama' => $request->nama,
            'posisi' => $request->posisi
        ]);

        return redirect('/karyawan');
    }

    // DELETE
    public function destroy($id)
    {
        Karyawan::destroy($id);

        return redirect('/karyawan');
    }
}