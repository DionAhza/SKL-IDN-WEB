<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Login SKL IDN WEB – Sistem Manajemen SKL SMK IDN" />
    <title>Login – SKL IDN WEB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(17, 24, 39, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(55, 65, 81, 0.5);
        }
        .glow { box-shadow: 0 0 60px rgba(59,130,246,0.15), 0 0 120px rgba(139,92,246,0.08); }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-12px); }
        }
        .floating { animation: float 4s ease-in-out infinite; }
    </style>
</head>
<body class="h-full bg-gray-950 flex items-center justify-center p-4 relative overflow-hidden">

    {{-- Background blobs --}}
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl"></div>
        <div class="absolute top-3/4 left-1/2 w-64 h-64 bg-indigo-600/8 rounded-full blur-3xl"></div>
    </div>

    {{-- Login Card --}}
    <div class="relative w-full max-w-md glow">
        <div class="glass rounded-3xl p-8 shadow-2xl">

            {{-- Logo & Brand --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-violet-600 shadow-lg floating mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">SKL IDN WEB</h1>
                <p class="text-gray-400 text-sm mt-1">Sistem Manajemen SKL SMK IDN</p>
            </div>

            {{-- Session Status --}}
            @if(session('status'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-900/40 border border-emerald-700/50 text-emerald-300 text-sm text-center">
                {{ session('status') }}
            </div>
            @endif

            {{-- Errors --}}
            @if($errors->any())
            <div class="mb-5 px-4 py-3 rounded-xl bg-red-900/40 border border-red-700/50 text-red-300 text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Email</label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full px-4 py-3 bg-gray-900/80 border border-gray-700/80 rounded-xl text-white placeholder-gray-600 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                           placeholder="email@sekolah.id"
                           required autofocus autocomplete="username">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Password</label>
                    <input id="password" type="password" name="password"
                           class="w-full px-4 py-3 bg-gray-900/80 border border-gray-700/80 rounded-xl text-white placeholder-gray-600 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                           placeholder="••••••••"
                           required autocomplete="current-password">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-600 bg-gray-800 text-blue-500 focus:ring-blue-500/30">
                        <span class="text-gray-400 text-sm">Ingat saya</span>
                    </label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-blue-400 hover:text-blue-300 text-sm transition-colors">
                        Lupa password?
                    </a>
                    @endif
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-violet-600 text-white font-bold text-sm hover:from-blue-500 hover:to-violet-500 transition-all duration-200 shadow-lg hover:shadow-blue-500/25 hover:-translate-y-0.5 transform active:translate-y-0">
                    Masuk ke Sistem
                </button>
            </form>

            {{-- Info --}}
            <div class="mt-6 pt-6 border-t border-gray-800 text-center">
                <p class="text-gray-600 text-xs">Hanya pengguna terdaftar yang dapat masuk.</p>
                <p class="text-gray-600 text-xs mt-1">Hubungi admin jika lupa akun Anda.</p>
            </div>
        </div>

        {{-- Version --}}
        <p class="text-center text-gray-700 text-xs mt-4">SKL IDN WEB v1.0 &copy; {{ date('Y') }} SMK IDN</p>
    </div>
</body>
</html>
