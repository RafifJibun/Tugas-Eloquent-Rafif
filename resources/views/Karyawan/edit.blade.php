@extends('layouts.main')

@section('content')

<div class="max-w-lg">
    {{-- Header --}}
    <div class="mb-8">
        <p class="text-violet-400 text-xs font-semibold uppercase tracking-widest mb-2">Karyawan</p>
        <h1 class="text-3xl font-bold text-white">Edit Karyawan</h1>
        <p class="text-gray-500 text-sm mt-1">Ubah data karyawan <span class="text-violet-400">{{ $karyawan->nama }}</span></p>
    </div>

    <div class="bg-gray-900/70 backdrop-blur-xl border border-gray-800 rounded-2xl p-8 shadow-xl shadow-black/30">
        <form action="{{ route('karyawan.update', ['id' => $karyawan->id]) }}" method="POST" class="space-y-6">
            @csrf
            <input name="_method" type="hidden" value="PUT">

            <div>
                <label style="color:#9ca3af;" class="block text-xs font-semibold uppercase tracking-widest mb-2">Nama</label>
                <input type="text" name="nama" value="{{ $karyawan->nama }}" placeholder="Masukkan nama karyawan" required
                    class="w-full bg-white/5 border border-white/10 text-gray-200 placeholder-gray-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Posisi</label>
                <input type="text" name="posisi" value="{{ $karyawan->posisi }}" placeholder="Masukkan posisi karyawan" required
                    class="w-full bg-white/5 border border-white/10 text-gray-200 placeholder-gray-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition">
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('karyawan') }}"
                   class="flex-1 text-center bg-white/5 hover:bg-white/8 border border-white/10 text-gray-400 font-medium py-3 rounded-xl text-sm transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 bg-violet-600 hover:bg-violet-500 text-white font-semibold py-3 rounded-xl text-sm transition shadow-lg shadow-violet-500/20">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection