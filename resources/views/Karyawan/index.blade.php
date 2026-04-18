@extends('layouts.main')

@section('content')

{{-- Header --}}
<div class="mb-10">
    <div class="flex items-start justify-between">
        <div>
            <p style="color:#a78bfa;" class="text-xs font-semibold uppercase tracking-widest mb-2">Manajemen</p>
            <h1 style="color:#fff;" class="text-3xl font-bold">Data Karyawan</h1>
            <p style="color:#6b7280;" class="text-sm mt-1">Kelola seluruh data karyawan perusahaan</p>
        </div>
        <a href="{{ route('karyawan.tambah') }}"
           class="flex items-center gap-2 bg-violet-600 hover:bg-violet-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-all duration-200 shadow-lg shadow-violet-500/20 mt-1">
            <span class="text-lg leading-none">+</span> Tambah Karyawan
        </a>
    </div>
</div>

{{-- Search --}}
<div class="mb-6">
    <form method="GET" action="{{ route('karyawan') }}" class="flex gap-3">
        <div class="relative flex-1 max-w-sm">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-sm">🔍</span>
            <input type="text" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari nama karyawan..."
                class="w-full bg-white/5 border border-white/10 text-gray-200 placeholder-gray-600 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition">
        </div>
        <button type="submit"
            class="bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 font-medium px-5 py-2.5 rounded-xl text-sm transition">
            Cari
        </button>
        @if($search ?? false)
            <a href="{{ route('karyawan') }}"
               class="text-gray-600 hover:text-gray-400 px-4 py-2.5 rounded-xl text-sm transition border border-white/5 hover:border-white/10">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel --}}
<div class="bg-gray-900/70 backdrop-blur-xl border border-gray-800 rounded-2xl overflow-hidden shadow-xl shadow-black/30">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-white/5">
                <th style="color:#4b5563;" class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-widest w-16">ID</th>
                <th style="color:#4b5563;" class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-widest">Nama</th>
                <th style="color:#4b5563;" class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-widest">Posisi</th>
                <th style="color:#4b5563;" class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-widest">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($karyawan as $p)
            <tr class="hover:bg-white/[0.02] transition-colors duration-150 group">
                <td style="color:#374151;" class="px-6 py-4 font-mono text-xs">{{ $p->id }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500/20 to-indigo-500/20 border border-violet-500/20 flex items-center justify-center text-violet-400 text-xs font-bold shrink-0">
                            {{ strtoupper(substr($p->nama, 0, 1)) }}
                        </div>
                        <span style="color:#fff;" class="font-medium">{{ $p->nama }}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span style="color:#a5b4fc; background:#312e81; border:1px solid #4338ca;" class="px-3 py-1 rounded-lg text-xs font-medium">{{ $p->posisi }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('absensi.index', ['search' => $p->nama]) }}"
                           class="bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                            Absensi
                        </a>
                        <a href="/karyawan/{{ $p->id }}"
                           class="bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/20 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                            Edit
                        </a>
                        <form action="{{ route('karyawan.delete', ['id' => $p->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Hapus karyawan ini?')"
                                class="bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 px-3 py-1.5 rounded-lg text-xs font-medium transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-16 text-center">
                    <p class="text-gray-600 text-sm">Belum ada data karyawan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Info jumlah --}}
@if(isset($karyawan) && count($karyawan) > 0)
<p class="text-gray-700 text-xs mt-4 px-1">Menampilkan {{ count($karyawan) }} karyawan</p>
@endif

@endsection