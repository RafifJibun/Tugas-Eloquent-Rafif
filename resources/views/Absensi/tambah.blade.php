@extends('layouts.main')

@section('content')

<div class="max-w-lg">
    {{-- Header --}}
    <div class="mb-8">
        <p class="text-violet-400 text-xs font-semibold uppercase tracking-widest mb-2">Absensi</p>
        <h1 class="text-3xl font-bold text-white">Tambah Absensi</h1>
        <p class="text-gray-500 text-sm mt-1">Catat kehadiran karyawan</p>
    </div>

    <div class="bg-gray-900/70 backdrop-blur-xl border border-gray-800 rounded-2xl p-8 shadow-xl shadow-black/30">
        <form action="{{ route('absensi.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label style="color:#9ca3af;" class="block text-xs font-semibold uppercase tracking-widest mb-2">Karyawan</label>
                <select name="karyawan_id" required
                    class="w-full bg-white/5 border border-white/10 text-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition">
                    <option value="" class="bg-gray-900">-- Pilih Karyawan --</option>
                    @foreach($karyawan as $k)
                        <option value="{{ $k->id }}" class="bg-gray-900">{{ $k->nama }} — {{ $k->posisi }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Tanggal</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                    class="w-full bg-white/5 border border-white/10 text-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Status Kehadiran</label>
                <div class="grid grid-cols-2 gap-3">
                    @foreach(['Hadir' => 'emerald', 'Izin' => 'amber', 'Sakit' => 'blue', 'Alpha' => 'red'] as $status => $color)
                    <label class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-xl px-4 py-3 cursor-pointer hover:border-{{ $color }}-500/40 transition has-[:checked]:border-{{ $color }}-500/50 has-[:checked]:bg-{{ $color }}-500/10">
                        <input type="radio" name="status" value="{{ $status }}"
                               {{ $status === 'Hadir' ? 'checked' : '' }}
                               class="accent-violet-500">
                        <span class="text-sm font-medium text-gray-300">{{ $status }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">
                    Keterangan <span class="text-gray-700 normal-case font-normal tracking-normal">(opsional)</span>
                </label>
                <textarea name="keterangan" rows="3"
                    placeholder="Contoh: Izin karena sakit demam..."
                    class="w-full bg-white/5 border border-white/10 text-gray-200 placeholder-gray-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition resize-none"></textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('absensi.index') }}"
                   class="flex-1 text-center bg-white/5 hover:bg-white/8 border border-white/10 text-gray-400 font-medium py-3 rounded-xl text-sm transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 bg-violet-600 hover:bg-violet-500 text-white font-semibold py-3 rounded-xl text-sm transition shadow-lg shadow-violet-500/20">
                    Simpan Absensi
                </button>
            </div>
        </form>
    </div>
</div>

@endsection