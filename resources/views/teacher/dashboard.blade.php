@extends('layouts.app')
@section('title','Review Submissions')
@section('page-title','Review Submissions')

@section('content')
<div class="space-y-5">

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([['Total',$stats['total'],'bg-blue-500/10 border-blue-500/30','text-blue-400'],['Pending',$stats['pending'],'bg-amber-500/10 border-amber-500/30','text-amber-400'],['Approved',$stats['approved'],'bg-emerald-500/10 border-emerald-500/30','text-emerald-400'],['Rejected',$stats['rejected'],'bg-red-500/10 border-red-500/30','text-red-400']] as [$label,$count,$bg,$tc])
        <div class="rounded-2xl border {{ $bg }} p-5">
            <p class="text-3xl font-black {{ $tc }}">{{ $count }}</p>
            <p class="text-gray-400 text-sm mt-1">{{ $label }}</p>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <form method="GET" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari siswa..." class="form-input text-sm py-2">
        <select name="class" class="form-input text-sm py-2">
            <option value="">Semua Kelas</option>
            @foreach($classes as $cl)<option value="{{ $cl }}" {{ $class===$cl?'selected':'' }}>{{ $cl }}</option>@endforeach
        </select>
        <select name="major" class="form-input text-sm py-2">
            <option value="">Semua Jurusan</option>
            @foreach($majors as $m)<option value="{{ $m }}" {{ $major===$m?'selected':'' }}>{{ $m }}</option>@endforeach
        </select>
        <select name="subject" class="form-input text-sm py-2">
            <option value="">Semua Subject</option>
            @foreach($subjects as $s)<option value="{{ $s }}" {{ $subject===$s?'selected':'' }}>{{ $s }}</option>@endforeach
        </select>
        <select name="status" class="form-input text-sm py-2">
            <option value="">Semua Status</option>
            @foreach(['pending','approved','rejected'] as $st)<option value="{{ $st }}" {{ $status===$st?'selected':'' }}>{{ ucfirst($st) }}</option>@endforeach
        </select>
        <button type="submit" class="btn-primary justify-center">Filter</button>
    </form>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Table --}}
    <div class="card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-left">
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Siswa</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Subject / Task</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Project</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Tgl Submit</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Status</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider">Nilai</th>
                        <th class="px-5 py-4 text-gray-400 font-semibold text-xs uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($submissions as $sub)
                    <tr class="hover:bg-gray-800/40 transition-colors">
                        <td class="px-5 py-4">
                            <p class="text-white font-semibold">{{ $sub->user->name }}</p>
                            <p class="text-gray-500 text-xs">{{ $sub->user->class }} · {{ $sub->user->major }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-gray-300 text-xs">{{ $sub->subject }}</p>
                            <p class="text-blue-300 font-semibold text-xs bg-blue-900/30 px-2 py-0.5 rounded-md inline-block mt-0.5">{{ $sub->task->task_name }}</p>
                        </td>
                        <td class="px-5 py-4 text-gray-300 max-w-xs truncate">{{ $sub->project_name ?? '-' }}</td>
                        <td class="px-5 py-4 text-gray-400 text-xs whitespace-nowrap">{{ $sub->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4"><span class="status-badge badge-{{ $sub->status }}">{{ ucfirst($sub->status) }}</span></td>
                        <td class="px-5 py-4 text-gray-300">{{ $sub->grade ?? '–' }}</td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('teacher.submission.show',$sub) }}" class="btn-primary py-1.5 px-3 text-xs">Review</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-gray-500">Tidak ada submission ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($submissions->hasPages())
        <div class="px-5 py-4 border-t border-gray-800">{{ $submissions->links() }}</div>
        @endif
    </div>
</div>
@endsection
