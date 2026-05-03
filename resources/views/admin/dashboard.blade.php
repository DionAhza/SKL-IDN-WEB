@extends('layouts.app')
@section('title','Dashboard Admin')
@section('page-title','Dashboard Admin')

@section('content')
<div class="space-y-6">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-red-600/15 via-orange-600/15 to-amber-600/15 border border-red-500/20 p-6">
        <h2 class="text-2xl font-bold text-white">Panel Admin 🔧</h2>
        <p class="text-gray-400 mt-1 text-sm">Kelola seluruh data pengguna dan sistem SKL IDN WEB.</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-blue-500/30 bg-blue-500/10 p-5">
            <div class="text-2xl mb-2">👥</div>
            <p class="text-3xl font-black text-white">{{ $stats['total_users'] }}</p>
            <p class="text-gray-400 text-sm mt-1">Total Users</p>
        </div>
        <div class="rounded-2xl border border-violet-500/30 bg-violet-500/10 p-5">
            <div class="text-2xl mb-2">🎓</div>
            <p class="text-3xl font-black text-white">{{ $stats['total_siswa'] }}</p>
            <p class="text-gray-400 text-sm mt-1">Siswa</p>
        </div>
        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5">
            <div class="text-2xl mb-2">📚</div>
            <p class="text-3xl font-black text-white">{{ $stats['total_guru'] }}</p>
            <p class="text-gray-400 text-sm mt-1">Guru</p>
        </div>
        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-5">
            <div class="text-2xl mb-2">📋</div>
            <p class="text-3xl font-black text-white">{{ $stats['total_tasks'] }}</p>
            <p class="text-gray-400 text-sm mt-1">Total Tasks</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-gray-700 bg-gray-900/60 p-5">
            <p class="text-sm text-gray-400">Total Submissions</p>
            <p class="text-4xl font-black text-white mt-1">{{ $stats['total_subs'] }}</p>
        </div>
        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5">
            <p class="text-sm text-amber-400">Pending Review</p>
            <p class="text-4xl font-black text-amber-400 mt-1">{{ $stats['pending_subs'] }}</p>
        </div>
        <div class="rounded-2xl border border-gray-700 bg-gray-900/60 p-5">
            <p class="text-sm text-gray-400">Admin Aktif</p>
            <p class="text-4xl font-black text-white mt-1">{{ $stats['total_admin'] }}</p>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card">
        <h3 class="text-sm font-semibold text-gray-300 mb-4">Quick Actions</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.users.index') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Kelola Users
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn-success">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah User
            </a>
            <a href="{{ route('admin.tasks.index') }}" class="btn-ghost">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Lihat Semua Tasks
            </a>
        </div>
    </div>

    {{-- Recent users --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-800 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-300">User Terbaru</h3>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-blue-400 hover:underline">Lihat semua →</a>
        </div>
        <table class="w-full text-sm">
            <tbody class="divide-y divide-gray-800/60">
                @foreach($recentUsers as $u)
                <tr class="hover:bg-gray-800/30 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center text-white font-bold text-xs">{{ mb_substr($u->name,0,1) }}</div>
                            <div>
                                <p class="text-white font-medium">{{ $u->name }}</p>
                                <p class="text-gray-500 text-xs">{{ $u->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <span class="status-badge {{ $u->role==='admin'?'badge-rejected':($u->role==='guru'?'badge-pending':'badge-approved') }}">{{ ucfirst($u->role) }}</span>
                    </td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $u->class ?? '–' }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('admin.users.edit',$u) }}" class="btn-ghost py-1 px-2 text-xs">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
