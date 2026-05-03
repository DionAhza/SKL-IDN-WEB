@extends('layouts.app')
@section('title','Semua Tasks')
@section('page-title','Semua Tasks')
@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Semua Tasks</h2>
            <p class="text-gray-400 text-sm">{{ $tasks->total() }} task</p>
        </div>
    </div>
    <form method="GET" class="flex gap-3">
        <select name="subject" class="form-input w-44 text-sm py-2" onchange="this.form.submit()">
            <option value="">Semua Subject</option>
            @foreach($subjects as $s)<option value="{{ $s }}" {{ request('subject')===$s?'selected':'' }}>{{ $s }}</option>@endforeach
        </select>
    </form>
    @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    <div class="card p-0 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-800 text-left">
                    <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase">Subject</th>
                    <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase">Task Name</th>
                    <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase">Dibuat Oleh</th>
                    <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase">Submissions</th>
                    <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase">Status</th>
                    <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/60">
                @forelse($tasks as $task)
                <tr class="hover:bg-gray-800/30">
                    <td class="px-5 py-4 text-gray-300 text-xs font-semibold uppercase">{{ $task->subject }}</td>
                    <td class="px-5 py-4 text-white font-medium">{{ $task->task_name }}</td>
                    <td class="px-5 py-4 text-gray-400">{{ $task->creator->name }}</td>
                    <td class="px-5 py-4 text-gray-300">{{ $task->submissions()->count() }}</td>
                    <td class="px-5 py-4"><span class="status-badge {{ $task->is_active?'badge-approved':'badge-rejected' }}">{{ $task->is_active?'Aktif':'Nonaktif' }}</span></td>
                    <td class="px-5 py-4 text-right">
                        <form method="POST" action="{{ route('admin.tasks.destroy',$task) }}" onsubmit="return confirm('Hapus task ini dan semua submission-nya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger py-1.5 px-3 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-gray-500">Belum ada task.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($tasks->hasPages())<div class="px-5 py-4 border-t border-gray-800">{{ $tasks->links() }}</div>@endif
    </div>
</div>
@endsection
