<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Hotel Reservasi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col justify-between p-5">
        <div>
            <div class="mb-8">
                <h1 class="text-xl font-bold text-amber-400">Hotel Admin</h1>
                <p class="text-xs text-slate-400">Panel Manajemen Reservasi</p>
            </div>
            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.kamar.index') }}"
                   class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.kamar.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Kelola Kamar
                </a>
                <a href="{{ route('admin.reservasi.index') }}"
   class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.reservasi.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
    Data Reservasi
</a>
<a href="{{ route('admin.pembayaran.index') }}"
   class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.pembayaran.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
    Verifikasi Pembayaran
</a>
                <a href="{{ route('admin.laporan.index') }}"
   class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.laporan.*') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
    Laporan Keuangan
</a>
            </nav>
        </div>

        <div class="border-t border-slate-800 pt-4">
            <p class="text-xs text-slate-400 mb-2">Login sebagai: <strong class="text-slate-200">{{ auth()->user()->nama }}</strong></p>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 rounded-lg transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <header class="mb-6 pb-4 border-b border-slate-800 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-slate-100">@yield('header', 'Dashboard')</h2>
            <span class="text-xs text-slate-400">{{ now()->format('d M Y') }}</span>
        </header>

        @if (session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-400 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>