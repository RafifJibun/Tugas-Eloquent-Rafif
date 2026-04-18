<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background:#0f1117;" class="min-h-screen font-sans">
    <nav style="background:#0f1117; border-bottom:1px solid #ffffff10;" class="px-10 py-4 flex items-center justify-between sticky top-0 backdrop-blur-md z-50">
        <div class="flex items-center gap-3">
            <div style="background:linear-gradient(135deg,#7c3aed,#4f46e5);" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold text-white">
                HR
            </div>
            <span style="color:#fff;" class="font-semibold tracking-tight">HR System</span>
        </div>
        <div style="background:#ffffff08;" class="flex items-center gap-1 rounded-xl p-1">
            <a href="{{ route('karyawan') }}"
   @if(request()->is('karyawan*'))
       style="background:#7c3aed; color:#fff;"
   @else
       style="color:#9ca3af;"
   @endif
   class="text-sm px-5 py-2 rounded-lg transition-all duration-200 font-medium">
    Karyawan
</a>
<a href="{{ route('absensi.index') }}"
   @if(request()->is('absensi*'))
       style="background:#7c3aed; color:#fff;"
   @else
       style="color:#9ca3af;"
   @endif
   class="text-sm px-5 py-2 rounded-lg transition-all duration-200 font-medium">
    Absensi
</a>
        </div>
    </nav>
    <div class="max-w-6xl mx-auto py-12 px-8">
        @yield('content')
    </div>
</body>
</html>