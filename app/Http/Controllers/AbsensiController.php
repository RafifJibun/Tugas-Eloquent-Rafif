<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $absensi = Absensi::with('karyawan')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('karyawan', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('absensi.index', compact('absensi', 'search'));
    }

    public function create()
    {
        $karyawan = Karyawan::all();
        return view('absensi.tambah', compact('karyawan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal'     => 'required|date',
            'status'      => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan'  => 'nullable|string',
        ]);

        Absensi::create($request->all());
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        Absensi::findOrFail($id)->delete();
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus!');
    }
}