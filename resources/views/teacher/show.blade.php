@extends('layouts.app')
@section('title','Review Submission')
@section('page-title','Review Submission')

@section('content')
<div class="max-w-3xl space-y-5">

    <a href="{{ route('teacher.dashboard') }}" class="btn-ghost py-1.5 px-3 text-xs inline-flex">← Kembali</a>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Student & Task info --}}
    <div class="card grid grid-cols-2 gap-4 text-sm">
        <div><p class="text-gray-500 text-xs mb-1">Siswa</p><p class="text-white font-semibold">{{ $submission->user->name }}</p></div>
        <div><p class="text-gray-500 text-xs mb-1">Kelas · Jurusan</p><p class="text-white">{{ $submission->user->class }} · {{ $submission->user->major }}</p></div>
        <div><p class="text-gray-500 text-xs mb-1">Subject</p><p class="text-white">{{ $submission->subject }}</p></div>
        <div><p class="text-gray-500 text-xs mb-1">Task</p><p class="text-blue-300 font-semibold">{{ $submission->task->task_name }}</p></div>
        <div><p class="text-gray-500 text-xs mb-1">Tgl Submit</p><p class="text-white">{{ $submission->created_at->format('d M Y H:i') }}</p></div>
        <div><p class="text-gray-500 text-xs mb-1">Status</p><span class="status-badge badge-{{ $submission->status }}">{{ ucfirst($submission->status) }}</span></div>
        @if($submission->grade)<div><p class="text-gray-500 text-xs mb-1">Nilai</p><p class="text-emerald-400 font-bold text-xl">{{ $submission->grade }}</p></div>@endif
    </div>

    {{-- Submission detail --}}
    <div class="card space-y-3">
        <h3 class="text-sm font-bold text-gray-300 uppercase tracking-wider">Detail Submission</h3>
        @foreach(['project_name'=>'Nama Project','video_title'=>'Judul Video','link_repo'=>'Link Repo','link_project'=>'Link Demo','link_demo_video'=>'Video Demo','link_youtube'=>'YouTube','link_shorts'=>'Shorts','link_youtube_diniyah'=>'YouTube Diniyah','sosmed_link'=>'Sosmed','link_gambar'=>'Gambar','notes'=>'Catatan Siswa'] as $field => $label)
            @if($submission->$field)
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-0.5">{{ $label }}</p>
                @if(str_starts_with($submission->$field ?? '','http'))
                    <a href="{{ $submission->$field }}" target="_blank" class="text-blue-400 hover:underline text-sm truncate block">{{ $submission->$field }}</a>
                @else
                    <p class="text-white text-sm">{{ $submission->$field }}</p>
                @endif
            </div>
            @endif
        @endforeach
        @if($submission->flyer)
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-0.5">Flyer / Karya</p>
            <a href="{{ Storage::url($submission->flyer) }}" target="_blank">
                <img src="{{ Storage::url($submission->flyer) }}" class="w-40 h-40 object-cover rounded-xl border border-gray-700 hover:opacity-80 transition-opacity" alt="Flyer">
            </a>
        </div>
        @endif
    </div>

    {{-- Review panels --}}
    <div class="grid md:grid-cols-2 gap-5">
        {{-- Approve --}}
        <div class="card">
            <h3 class="text-sm font-bold text-emerald-400 uppercase tracking-wider mb-4">✓ Setujui</h3>
            <form method="POST" action="{{ route('teacher.submission.approve',$submission) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="form-label">Nilai (0–100) *</label>
                    <input type="number" name="grade" min="0" max="100" step="0.01" class="form-input" placeholder="85" required>
                </div>
                <div>
                    <label class="form-label">Komentar</label>
                    <textarea name="comment" rows="2" class="form-input" placeholder="Bagus! Project sudah sesuai kriteria."></textarea>
                </div>
                <button type="submit" class="btn-success w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Setujui Submission
                </button>
            </form>
        </div>

        {{-- Reject --}}
        <div class="card">
            <h3 class="text-sm font-bold text-red-400 uppercase tracking-wider mb-4">✗ Tolak</h3>
            <form method="POST" action="{{ route('teacher.submission.reject',$submission) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="form-label">Alasan Penolakan *</label>
                    <textarea name="comment" rows="4" class="form-input" placeholder="Tuliskan alasan penolakan secara jelas agar siswa bisa memperbaiki..." required></textarea>
                </div>
                <button type="submit" class="btn-danger w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Tolak Submission
                </button>
            </form>
        </div>
    </div>

    {{-- Submission history for this task+student --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-800">
            <h3 class="text-sm font-semibold text-gray-300">Riwayat Submission Task Ini ({{ $history->count() }}x)</h3>
        </div>
        <div class="divide-y divide-gray-800/60">
            @foreach($history as $i => $h)
            <div class="px-5 py-3 flex items-center justify-between {{ $h->id===$submission->id ? 'bg-blue-900/10' : '' }}">
                <div class="text-sm">
                    <span class="text-gray-400 text-xs">#{{ $history->count()-$i }}</span>
                    <span class="text-gray-300 ml-2">{{ $h->created_at->format('d M Y H:i') }}</span>
                    @if($h->id===$submission->id)<span class="text-xs text-blue-400 ml-2 font-semibold">(yang sedang direview)</span>@endif
                </div>
                <div class="flex items-center gap-3">
                    @if($h->grade)<span class="text-emerald-400 text-sm font-bold">{{ $h->grade }}</span>@endif
                    <span class="status-badge badge-{{ $h->status }}">{{ ucfirst($h->status) }}</span>
                    @if($h->id!==$submission->id)
                    <a href="{{ route('teacher.submission.show',$h) }}" class="btn-ghost py-1 px-2 text-xs">Lihat</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
