@extends('layouts.app')
@section('title','Edit Task')
@section('page-title','Edit Task')

@section('content')
<div class="max-w-xl space-y-5">
    <a href="{{ route('teacher.tasks.index') }}" class="btn-ghost py-1.5 px-3 text-xs inline-flex">← Kembali</a>

    @if($errors->any())
    <div class="alert-error space-y-1">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-bold text-white">Edit Task</h2>
            <span class="text-xs text-gray-500">{{ $task->submissions()->count() }} submission terkait</span>
        </div>
        <form method="POST" action="{{ route('teacher.tasks.update',$task) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Subject *</label>
                <select name="subject" class="form-input" required>
                    @foreach($subjects as $s)
                        <option value="{{ $s }}" {{ (old('subject',$task->subject)===$s)?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Nama Task *</label>
                <input type="text" name="task_name" class="form-input" value="{{ old('task_name',$task->task_name) }}" required>
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-input">{{ old('description',$task->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" class="w-4 h-4 rounded accent-blue-500" {{ old('is_active',$task->is_active?'1':'0')==='1'?'checked':'' }}>
                <label for="is_active" class="text-gray-300 text-sm font-medium">Task aktif</label>
            </div>
            <div class="pt-2">
                <button type="submit" class="btn-primary w-full justify-center">Perbarui Task</button>
            </div>
        </form>
    </div>
</div>
@endsection
