@extends('layouts.app')
@section('title','Manajemen User')
@section('page-title','Manajemen User')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Daftar User</h2>
            <p class="text-gray-400 text-sm">{{ $users->total() }} user terdaftar</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah User
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email..." class="form-input w-56 text-sm py-2">
        <select name="role" class="form-input w-36 text-sm py-2" onchange="this.form.submit()">
            <option value="">Semua Role</option>
            @foreach(['admin','guru','siswa'] as $r)<option value="{{ $r }}" {{ request('role')===$r?'selected':'' }}>{{ ucfirst($r) }}</option>@endforeach
        </select>
        <select name="major" class="form-input w-36 text-sm py-2" onchange="this.form.submit()">
            <option value="">Semua Jurusan</option>
            @foreach(['RPL','TKJ','DKV'] as $m)<option value="{{ $m }}" {{ request('major')===$m?'selected':'' }}>{{ $m }}</option>@endforeach
        </select>
        <button type="submit" class="btn-ghost text-sm py-2 px-4">Cari</button>
    </form>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-left">
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Nama</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Email</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Role</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Jurusan</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Kelas</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($users as $u)
                    <tr class="hover:bg-gray-800/30 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center text-white font-bold text-xs">{{ mb_substr($u->name,0,1) }}</div>
                                <span class="text-white font-medium">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-gray-400">{{ $u->email }}</td>
                        <td class="px-5 py-4">
                            <span class="status-badge {{ $u->role==='admin'?'badge-rejected':($u->role==='guru'?'badge-pending':'badge-approved') }}">{{ ucfirst($u->role) }}</span>
                        </td>
                        <td class="px-5 py-4 text-gray-300">{{ $u->major ?? '–' }}</td>
                        <td class="px-5 py-4 text-gray-300">{{ $u->class ?? '–' }}</td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit',$u) }}" class="btn-ghost py-1.5 px-3 text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy',$u) }}" onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger py-1.5 px-3 text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-gray-500">Tidak ada user ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-5 py-4 border-t border-gray-800">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
