@extends('layouts.app')
@section('title','Submit: '.$task->task_name)
@section('page-title','Submit Project')

@section('content')
<div class="max-w-2xl space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('student.dashboard') }}" class="btn-ghost py-1.5 px-3 text-xs">← Kembali</a>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">{{ $task->subject }}</p>
            <h2 class="text-xl font-bold text-white">{{ $task->task_name }}</h2>
        </div>
    </div>

    @if($task->description)
    <div class="card !py-3">
        <p class="text-sm text-gray-300">📋 {{ $task->description }}</p>
    </div>
    @endif

    @if($historyCount > 0)
    <div class="px-4 py-3 rounded-xl bg-blue-900/20 border border-blue-500/30 text-blue-300 text-sm flex items-center justify-between">
        <span>Kamu sudah submit {{ $historyCount }}x sebelumnya. Submission baru akan ditambahkan ke riwayat.</span>
        <a href="{{ route('student.history',$task) }}" class="text-xs text-blue-400 hover:underline font-semibold ml-3 whitespace-nowrap">Lihat Riwayat →</a>
    </div>
    @endif

    @if($errors->any())
    <div class="alert-error space-y-1">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('student.submit.store',$task) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- RPL / TKJ --}}
            @if(in_array($task->subject,['RPL','TKJ']))
                <div>
                    <label class="form-label">Nama Project *</label>
                    <input type="text" name="project_name" class="form-input" value="{{ old('project_name') }}" placeholder="Contoh: Sistem Informasi Perpustakaan">
                </div>
                <div>
                    <label class="form-label">Link Repository (GitHub/GitLab)</label>
                    <input type="url" name="link_repo" class="form-input" value="{{ old('link_repo') }}" placeholder="https://github.com/...">
                </div>
                <div>
                    <label class="form-label">Link Demo / Deploy</label>
                    <input type="url" name="link_project" class="form-input" value="{{ old('link_project') }}" placeholder="https://myapp.vercel.app">
                </div>
                <div>
                    <label class="form-label">Link Demo Video</label>
                    <input type="url" name="link_demo_video" class="form-input" value="{{ old('link_demo_video') }}" placeholder="https://youtube.com/...">
                </div>
                <div>
                    <label class="form-label">Upload Flyer / Poster (Maks 3MB)</label>
                    <input type="file" name="flyer" accept="image/*" class="form-input py-2">
                </div>

            {{-- DKV --}}
            @elseif($task->subject==='DKV')
                <div>
                    <label class="form-label">Nama Project *</label>
                    <input type="text" name="project_name" class="form-input" value="{{ old('project_name') }}" placeholder="Contoh: Desain Logo SMK IDN">
                </div>
                <div>
                    <label class="form-label">Link Project</label>
                    <input type="url" name="link_project" class="form-input" value="{{ old('link_project') }}" placeholder="https://drive.google.com/...">
                </div>
                <div>
                    <label class="form-label">Link Video Demo / Presentasi</label>
                    <input type="url" name="link_demo_video" class="form-input" value="{{ old('link_demo_video') }}" placeholder="https://youtube.com/...">
                </div>
                <div>
                    <label class="form-label">Upload Karya (Gambar, Maks 3MB)</label>
                    <input type="file" name="flyer" accept="image/*" class="form-input py-2">
                </div>

            {{-- English --}}
            @elseif($task->subject==='English')
                <div>
                    <label class="form-label">Nama Project *</label>
                    <input type="text" name="project_name" class="form-input" value="{{ old('project_name') }}" placeholder="Contoh: My School Life Presentation">
                </div>
                <div>
                    <label class="form-label">Judul Video *</label>
                    <input type="text" name="video_title" class="form-input" value="{{ old('video_title') }}" placeholder="Contoh: Speaking Test – Budi Cahyono">
                </div>
                <div>
                    <label class="form-label">Link YouTube</label>
                    <input type="url" name="link_youtube" class="form-input" value="{{ old('link_youtube') }}" placeholder="https://youtube.com/...">
                </div>

            {{-- Diniyah --}}
            @elseif($task->subject==='Diniyah')
                <div>
                    <label class="form-label">Nama Project *</label>
                    <input type="text" name="project_name" class="form-input" value="{{ old('project_name') }}" placeholder="Contoh: Tilawah Surat Al-Baqarah">
                </div>
                <div>
                    <label class="form-label">Judul Video *</label>
                    <input type="text" name="video_title" class="form-input" value="{{ old('video_title') }}" placeholder="Contoh: Tilawah – Budi Cahyono">
                </div>
                <div>
                    <label class="form-label">Link YouTube Shorts</label>
                    <input type="url" name="link_shorts" class="form-input" value="{{ old('link_shorts') }}" placeholder="https://youtube.com/shorts/...">
                </div>
                <div>
                    <label class="form-label">Link YouTube Video</label>
                    <input type="url" name="link_youtube_diniyah" class="form-input" value="{{ old('link_youtube_diniyah') }}" placeholder="https://youtube.com/...">
                </div>
                <div>
                    <label class="form-label">Link Media Sosial</label>
                    <input type="url" name="sosmed_link" class="form-input" value="{{ old('sosmed_link') }}" placeholder="https://instagram.com/...">
                </div>
                <div>
                    <label class="form-label">Link Gambar / Drive</label>
                    <input type="url" name="link_gambar" class="form-input" value="{{ old('link_gambar') }}" placeholder="https://drive.google.com/...">
                </div>
            @endif

            {{-- Common notes --}}
            <div>
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" rows="3" class="form-input" placeholder="Catatan untuk guru (opsional)...">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary w-full justify-center text-base py-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim Submission
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
