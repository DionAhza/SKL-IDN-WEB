@extends('layouts.app')
@section('title','Buat Task Baru')
@section('page-title','Buat Task Baru')

@section('content')
<div class="max-w-xl space-y-5">
    <a href="{{ route('teacher.tasks.index') }}" class="btn-ghost py-1.5 px-3 text-xs inline-flex">← Kembali</a>

    @if($errors->any())
    <div class="alert-error space-y-1">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <h2 class="text-lg font-bold text-white mb-5">Form Task Baru</h2>
        <form method="POST" action="{{ route('teacher.tasks.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Subject *</label>
                <select name="subject" class="form-input" required>
                    <option value="">-- Pilih Subject --</option>
                    @foreach($subjects as $s)
                        <option value="{{ $s }}" {{ old('subject')===$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Nama Task *</label>
                <input type="text" name="task_name" class="form-input" value="{{ old('task_name') }}" placeholder="Contoh: Payroll App, Speaking Project..." required>
                <p class="text-xs text-gray-500 mt-1.5">Nama task harus unik per subject.</p>
            </div>
            <div>
                <label class="form-label">Deskripsi (opsional)</label>
                <textarea name="description" rows="3" class="form-input" placeholder="Deskripsi tugas untuk siswa...">{{ old('description') }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" class="w-4 h-4 rounded accent-blue-500" {{ old('is_active','1')==='1'?'checked':'' }}>
                <label for="is_active" class="text-gray-300 text-sm font-medium">Task aktif (tampil di dashboard siswa)</label>
            </div>
            <div class="pt-2">
                <button type="submit" class="btn-primary w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
