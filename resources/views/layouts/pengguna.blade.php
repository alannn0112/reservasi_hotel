<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reservasi Hotel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="{{ route('pengguna.dashboard') }}" class="text-xl font-bold text-amber-400">Grand Hotel</a>
            <div class="flex items-center space-x-6 text-sm">
                <a href="{{ route('pengguna.dashboard') }}"
                   class="{{ request()->routeIs('pengguna.dashboard') ? 'text-amber-400 font-semibold' : 'text-slate-300 hover:text-amber-400' }}">
                    Beranda
                </a>
                <a href="{{ route('pengguna.kamar.index') }}"
   class="{{ request()->routeIs('pengguna.kamar.*') || request()->routeIs('pengguna.reservasi.*') ? 'text-amber-400 font-semibold' : 'text-slate-300 hover:text-amber-400' }}">
    Daftar Kamar
</a>
                <a href="{{ route('pengguna.riwayat.index') }}"
   class="{{ request()->routeIs('pengguna.riwayat.*') || request()->routeIs('pengguna.pembayaran.*') ? 'text-amber-400 font-semibold' : 'text-slate-300 hover:text-amber-400' }}">
    Riwayat Reservasi
</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-3 py-1.5 rounded-lg transition">
                        Logout ({{ auth()->user()->nama }})
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto p-6">
        @if (session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-400 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-900 border-t border-slate-800 text-center py-4 text-xs text-slate-500">
        © {{ date('Y') }} Sistem Reservasi Hotel.
    </footer>
</body>
</html>