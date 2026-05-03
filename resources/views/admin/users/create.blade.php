@extends('layouts.app')
@section('title','Tambah User')
@section('page-title','Tambah User')

@section('content')
<div class="max-w-xl space-y-5">
    <a href="{{ route('admin.users.index') }}" class="btn-ghost py-1.5 px-3 text-xs inline-flex">← Kembali</a>

    @if($errors->any())
    <div class="alert-error space-y-1">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <h2 class="text-lg font-bold text-white mb-5">Tambah User Baru</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form')
            <div class="pt-5">
                <button type="submit" class="btn-primary w-full justify-center">Tambah User</button>
            </div>
        </form>
    </div>
</div>
@endsection
