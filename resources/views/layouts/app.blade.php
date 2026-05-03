<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title','SKL IDN WEB') – SMK IDN</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Inter',sans-serif;}
        .nav-link{display:flex;align-items:center;gap:.75rem;padding:.625rem .75rem;border-radius:.75rem;font-size:.875rem;font-weight:500;color:#9ca3af;transition:all 150ms ease;}
        .nav-link:hover{background:rgba(255,255,255,.05);color:#fff;}
        .nav-link-active{background:linear-gradient(135deg,rgba(59,130,246,.2),rgba(139,92,246,.2));color:#93c5fd;border:1px solid rgba(59,130,246,.2);}
        .nav-section{padding:.25rem .75rem;margin-top:1rem;margin-bottom:.375rem;font-size:.7rem;font-weight:700;color:#4b5563;text-transform:uppercase;letter-spacing:.08em;}
        .status-badge{display:inline-flex;align-items:center;padding:.2rem .65rem;border-radius:9999px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;}
        .badge-pending {background:rgba(245,158,11,.15);color:#fbbf24;border:1px solid rgba(245,158,11,.3);}
        .badge-approved{background:rgba(16,185,129,.15);color:#34d399;border:1px solid rgba(16,185,129,.3);}
        .badge-rejected{background:rgba(239,68,68,.15); color:#f87171;border:1px solid rgba(239,68,68,.3);}
        .card{background:rgba(17,24,39,.8);border:1px solid rgba(55,65,81,.6);border-radius:1rem;padding:1.5rem;}
        .btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;border-radius:.75rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;font-weight:600;font-size:.875rem;transition:all 200ms;cursor:pointer;border:none;text-decoration:none;}
        .btn-primary:hover{opacity:.9;transform:translateY(-1px);box-shadow:0 4px 15px rgba(59,130,246,.3);}
        .btn-success{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;border-radius:.75rem;background:rgba(16,185,129,.15);color:#34d399;font-weight:600;font-size:.875rem;border:1px solid rgba(16,185,129,.3);transition:all 200ms;cursor:pointer;text-decoration:none;}
        .btn-success:hover{background:rgba(16,185,129,.25);}
        .btn-danger{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;border-radius:.75rem;background:rgba(239,68,68,.15);color:#f87171;font-weight:600;font-size:.875rem;border:1px solid rgba(239,68,68,.3);transition:all 200ms;cursor:pointer;text-decoration:none;}
        .btn-danger:hover{background:rgba(239,68,68,.25);}
        .btn-ghost{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;border-radius:.75rem;background:rgba(255,255,255,.05);color:#9ca3af;font-weight:600;font-size:.875rem;border:1px solid rgba(255,255,255,.08);transition:all 200ms;cursor:pointer;text-decoration:none;}
        .btn-ghost:hover{background:rgba(255,255,255,.1);color:#fff;}
        .form-input{width:100%;padding:.625rem .875rem;background:rgba(17,24,39,.8);border:1px solid rgba(55,65,81,.8);border-radius:.75rem;color:#f9fafb;font-size:.875rem;transition:border-color 200ms,box-shadow 200ms;}
        .form-input:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.1);}
        .form-input::placeholder{color:#6b7280;}
        select.form-input option{background:#111827;}
        .form-label{display:block;font-size:.8125rem;font-weight:600;color:#9ca3af;margin-bottom:.375rem;text-transform:uppercase;letter-spacing:.05em;}
        .alert-success{padding:.875rem 1rem;border-radius:.75rem;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);color:#34d399;font-size:.875rem;}
        .alert-error{padding:.875rem 1rem;border-radius:.75rem;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;font-size:.875rem;}
    </style>
</head>
<body class="h-full bg-gray-950 text-gray-100 antialiased">
<div class="flex h-full min-h-screen">

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out bg-gray-900 border-r border-gray-800 flex flex-col">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-800">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-white text-sm leading-tight">SKL IDN WEB</p>
                <p class="text-gray-500 text-xs">SMK IDN</p>
            </div>
        </div>

        {{-- User info --}}
        <div class="px-4 py-4 border-b border-gray-800">
            <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-gray-800/60">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center font-bold text-white text-sm uppercase">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-xs font-medium
                        @if(auth()->user()->role==='admin') bg-red-900/60 text-red-300
                        @elseif(auth()->user()->role==='guru') bg-amber-900/60 text-amber-300
                        @else bg-blue-900/60 text-blue-300 @endif">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-4 py-4 space-y-0.5 overflow-y-auto">

            @if(auth()->user()->isAdmin())
                <p class="nav-section">Admin</p>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'nav-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Manajemen User
                </a>
                <a href="{{ route('admin.tasks.index') }}" class="nav-link {{ request()->routeIs('admin.tasks.*') ? 'nav-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Semua Tasks
                </a>

            @elseif(auth()->user()->isGuru())
                <p class="nav-section">Guru</p>
                <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'nav-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Review Submissions
                </a>
                <a href="{{ route('teacher.rekap') }}" class="nav-link {{ request()->routeIs('teacher.rekap') ? 'nav-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M10 6h4M10 18h4"/></svg>
                    Rekap Data
                </a>
                <p class="nav-section">Task Management</p>
                <a href="{{ route('teacher.tasks.index') }}" class="nav-link {{ request()->routeIs('teacher.tasks.*') ? 'nav-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Kelola Tasks
                </a>

            @else
                <p class="nav-section">Siswa</p>
                <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'nav-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
            @endif
        </nav>

        {{-- Logout --}}
        <div class="px-4 py-4 border-t border-gray-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-400 hover:bg-red-900/30 hover:text-red-400 transition-colors text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black/60 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
        <header class="sticky top-0 z-30 bg-gray-900/80 backdrop-blur border-b border-gray-800 px-4 lg:px-8 h-16 flex items-center gap-4">
            <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-base font-bold text-white truncate">@yield('page-title','Dashboard')</h1>
        </header>

        <main class="flex-1 px-4 lg:px-8 py-6 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</div>

<style>
    @keyframes fadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
    main > *{animation:fadeIn .25s ease forwards;}
</style>
<script>
    function toggleSidebar(){
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.toggle('hidden');
    }
</script>
@stack('scripts')
</body>
</html>
