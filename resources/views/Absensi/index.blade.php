@extends('layouts.main')

@section('content')

{{-- Header --}}
<div class="mb-10">
    <div class="flex items-start justify-between">
        <div>
            <p style="color:#a78bfa;" class="text-xs font-semibold uppercase tracking-widest mb-2">Kehadiran</p>
            <h1 style="color:#fff;" class="text-3xl font-bold">Data Absensi</h1>
            <p style="color:#6b7280;" class="text-sm mt-1">Rekap kehadiran seluruh karyawan</p>
        </div>
        <div class="flex gap-3 mt-1">
            <a href="{{ route('karyawan') }}"
               class="flex items-center gap-2 bg-white/5 hover:bg-white/8 border border-white/10 text-gray-300 font-medium text-sm px-5 py-2.5 rounded-xl transition">
                ← Karyawan
            </a>
            <a href="{{ route('absensi.create') }}"
               class="flex items-center gap-2 bg-violet-600 hover:bg-violet-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-lg shadow-violet-500/20">
                <span class="text-lg leading-none">+</span> Tambah
            </a>
        </div>
    </div>
</div>

{{-- Search --}}
<div class="mb-6">
    <form method="GET" action="{{ route('absensi.index') }}" class="flex gap-3">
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
            <a href="{{ route('absensi.index') }}"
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
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-widest w-16">ID</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-widest">Karyawan</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-widest">Tanggal</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-widest">Keterangan</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-widest">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($absensi as $item)
            <tr class="hover:bg-white/[0.02] transition-colors duration-150">
                <td class="px-6 py-4 text-gray-700 font-mono text-xs">{{ $item->id }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500/20 to-indigo-500/20 border border-violet-500/20 flex items-center justify-center text-violet-400 text-xs font-bold shrink-0">
                            {{ strtoupper(substr($item->karyawan->nama, 0, 1)) }}
                        </div>
                        <div>
                            <p style="color:#fff;" class="font-medium">{{ $item->karyawan->nama }}</p>
                            <p style="color:#4b5563;" class="text-xs mt-0.5">{{ $item->karyawan->posisi }}</p>
                        </div>
                    </div>
                </td>
               <td style="color:#9ca3af;" class="px-6 py-4 text-sm">
                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                </td>
                <td class="px-6 py-4">
                    @if($item->status == 'Hadir')
                        <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1 rounded-lg text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Hadir
                        </span>
                    @elseif($item->status == 'Izin')
                        <span class="inline-flex items-center gap-1.5 bg-amber-500/10 text-amber-400 border border-amber-500/20 px-3 py-1 rounded-lg text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Izin
                        </span>
                    @elseif($item->status == 'Sakit')
                        <span class="inline-flex items-center gap-1.5 bg-blue-500/10 text-blue-400 border border-blue-500/20 px-3 py-1 rounded-lg text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span> Sakit
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 bg-red-500/10 text-red-400 border border-red-500/20 px-3 py-1 rounded-lg text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Alpha
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-500 text-sm max-w-xs truncate">
                    {{ $item->keterangan ?? '-' }}
                </td>
                <td class="px-6 py-4 text-right">
                    <form action="{{ route('absensi.destroy', $item->id) }}" method="POST"
                        onsubmit="return confirm('Hapus absensi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 px-3 py-1.5 rounded-lg text-xs font-medium transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center">
                    <p class="text-gray-600 text-sm">Belum ada data absensi</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $absensi->appends(['search' => $search ?? ''])->links() }}
</div>

@endsection