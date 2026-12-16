<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Reservasi Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-slate-800 border border-slate-700 rounded-xl p-8 shadow-xl">
        <h2 class="text-2xl font-bold text-center text-amber-400 mb-2">Hotel Reservasi</h2>
        <p class="text-sm text-slate-400 text-center mb-6">Silakan masuk ke akun Anda</p>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500 text-red-400 text-sm p-3 rounded-lg mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm mb-1 text-slate-300">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2 rounded-lg bg-slate-900 border border-slate-700 focus:border-amber-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm mb-1 text-slate-300">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 rounded-lg bg-slate-900 border border-slate-700 focus:border-amber-400 focus:outline-none">
            </div>
            <button type="submit"
                class="w-full bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold py-2.5 rounded-lg transition">
                Masuk
            </button>
        </form>

        <p class="text-sm text-center text-slate-400 mt-6">
            Belum punya akun? <a href="{{ route('register') }}" class="text-amber-400 hover:underline">Daftar sekarang</a>
        </p>
    </div>
</body>
</html>