@extends('layouts.app')
@section('title','Riwayat: '.$task->task_name)
@section('page-title','Riwayat Submission')

@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('student.dashboard') }}" class="btn-ghost py-1.5 px-3 text-xs">← Dashboard</a>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider">{{ $task->subject }}</p>
            <h2 class="text-xl font-bold text-white">{{ $task->task_name }}</h2>
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('student.submit',$task) }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Submit Lagi
        </a>
    </div>

    @forelse($submissions as $i => $sub)
    <div class="card space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-xs font-bold text-gray-300">
                    #{{ $submissions->total() - (($submissions->currentPage()-1)*$submissions->perPage()) - $i }}
                </div>
                <div>
                    <p class="text-white font-semibold text-sm">Submission {{ $sub->created_at->format('d M Y H:i') }}</p>
                    <p class="text-gray-500 text-xs">{{ $sub->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <span class="status-badge badge-{{ $sub->status }}">{{ ucfirst($sub->status) }}</span>
        </div>

        <div class="grid grid-cols-2 gap-3 text-sm">
            @if($sub->project_name)
            <div><p class="text-gray-500 text-xs mb-0.5">Nama Project</p><p class="text-white font-medium">{{ $sub->project_name }}</p></div>
            @endif
            @if($sub->grade)
            <div><p class="text-gray-500 text-xs mb-0.5">Nilai</p><p class="text-emerald-400 font-bold text-lg">{{ $sub->grade }}</p></div>
            @endif
            @if($sub->video_title)
            <div><p class="text-gray-500 text-xs mb-0.5">Judul Video</p><p class="text-white">{{ $sub->video_title }}</p></div>
            @endif
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach(['link_repo'=>'Repo','link_project'=>'Demo','link_demo_video'=>'Video','link_youtube'=>'YouTube','link_shorts'=>'Shorts','link_youtube_diniyah'=>'YouTube','sosmed_link'=>'Sosmed','link_gambar'=>'Gambar'] as $field => $label)
                @if($sub->$field)
                <a href="{{ $sub->$field }}" target="_blank" class="btn-ghost py-1 px-3 text-xs">🔗 {{ $label }}</a>
                @endif
            @endforeach
            @if($sub->flyer)
            <a href="{{ Storage::url($sub->flyer) }}" target="_blank" class="btn-ghost py-1 px-3 text-xs">🖼 Flyer</a>
            @endif
        </div>

        @if($sub->comment)
        <div class="px-4 py-3 rounded-xl bg-gray-800/60 border border-gray-700/60">
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Komentar Guru</p>
            <p class="text-gray-300 text-sm">{{ $sub->comment }}</p>
        </div>
        @endif

        @if($sub->notes)
        <div class="px-4 py-3 rounded-xl bg-gray-800/40">
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Catatan Kamu</p>
            <p class="text-gray-400 text-sm">{{ $sub->notes }}</p>
        </div>
        @endif
    </div>
    @empty
    <div class="card text-center py-12 text-gray-500">Belum ada submission untuk task ini.</div>
    @endforelse

    @if($submissions->hasPages())
    <div>{{ $submissions->links() }}</div>
    @endif
</div>
@endsection
