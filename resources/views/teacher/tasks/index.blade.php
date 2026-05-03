@extends('layouts.app')
@section('title','Kelola Tasks')
@section('page-title','Kelola Tasks')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Daftar Tasks</h2>
            <p class="text-gray-400 text-sm mt-0.5">{{ $tasks->total() }} task dibuat</p>
        </div>
        <a href="{{ route('teacher.tasks.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Task Baru
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex gap-3 flex-wrap">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari task..." class="form-input w-56 text-sm py-2">
        <select name="subject" class="form-input w-44 text-sm py-2" onchange="this.form.submit()">
            <option value="">Semua Subject</option>
            @foreach($subjects as $s)<option value="{{ $s }}" {{ $subject===$s?'selected':'' }}>{{ $s }}</option>@endforeach
        </select>
        <button type="submit" class="btn-ghost text-sm py-2 px-4">Filter</button>
    </form>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Cards grouped by subject --}}
    @php
        $grouped = $tasks->groupBy('subject');
        $subjectColors = ['RPL'=>'blue','TKJ'=>'cyan','DKV'=>'pink','English'=>'emerald','Diniyah'=>'amber'];
    @endphp

    @forelse($grouped as $subj => $subjectTasks)
    @php $c = $subjectColors[$subj] ?? 'blue'; @endphp
    <div>
        <div class="flex items-center gap-2 mb-3">
            <div class="w-2 h-2 rounded-full bg-{{ $c }}-400"></div>
            <h3 class="text-sm font-bold text-gray-300 uppercase tracking-wider">{{ $subj }}</h3>
            <span class="text-xs text-gray-500">({{ $subjectTasks->count() }} task)</span>
        </div>
        <div class="space-y-2">
            @foreach($subjectTasks as $task)
            <div class="flex items-center justify-between px-4 py-3 rounded-xl border border-gray-800 bg-gray-900/40 hover:bg-gray-800/40 transition-colors">
                <div class="flex items-center gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-white font-semibold text-sm">{{ $task->task_name }}</p>
                            @if(!$task->is_active)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-700 text-gray-400">Nonaktif</span>
                            @endif
                        </div>
                        @if($task->description)
                            <p class="text-gray-500 text-xs mt-0.5">{{ Str::limit($task->description,80) }}</p>
                        @endif
                        <p class="text-gray-600 text-xs mt-0.5">Dibuat oleh {{ $task->creator->name }} · {{ $task->created_at->format('d M Y') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-xs text-gray-500">{{ $task->submissions()->count() }} submission</span>
                    <a href="{{ route('teacher.tasks.edit',$task) }}" class="btn-ghost py-1.5 px-3 text-xs">Edit</a>
                    <form method="POST" action="{{ route('teacher.tasks.destroy',$task) }}" onsubmit="return confirm('Hapus task ini? Semua submission terkait juga akan terhapus.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger py-1.5 px-3 text-xs">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="card text-center py-12 text-gray-500">
        <p>Belum ada task. Buat task pertama Anda!</p>
    </div>
    @endforelse

    @if($tasks->hasPages())
    <div>{{ $tasks->links() }}</div>
    @endif
</div>
@endsection
