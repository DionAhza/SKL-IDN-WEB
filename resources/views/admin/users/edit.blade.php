@extends('layouts.app')
@section('title','Edit User')
@section('page-title','Edit User')

@section('content')
<div class="max-w-xl space-y-5">
    <a href="{{ route('admin.users.index') }}" class="btn-ghost py-1.5 px-3 text-xs inline-flex">← Kembali</a>

    @if($errors->any())
    <div class="alert-error space-y-1">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-bold text-white">Edit User: {{ $user->name }}</h2>
            <span class="status-badge {{ $user->role==='admin'?'badge-rejected':($user->role==='guru'?'badge-pending':'badge-approved') }}">{{ ucfirst($user->role) }}</span>
        </div>
        <form method="POST" action="{{ route('admin.users.update',$user) }}">
            @csrf @method('PUT')
            @include('admin.users._form')
            <div class="pt-5">
                <button type="submit" class="btn-primary w-full justify-center">Perbarui User</button>
            </div>
        </form>
    </div>
</div>
@endsection
