@extends('layouts.app')
@section('title','Dashboard Siswa')
@section('page-title','Dashboard Siswa')

@section('content')
@php
    $colorMap = ['RPL'=>'blue','TKJ'=>'cyan','DKV'=>'pink','English'=>'emerald','Diniyah'=>'amber'];
    $colors   = ['blue'=>'border-blue-500/30 bg-blue-500/5','cyan'=>'border-cyan-500/30 bg-cyan-500/5','pink'=>'border-pink-500/30 bg-pink-500/5','emerald'=>'border-emerald-500/30 bg-emerald-500/5','amber'=>'border-amber-500/30 bg-amber-500/5'];
@endphp
<div class="max-w-4xl space-y-6">

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600/20 via-violet-600/20 to-indigo-600/20 border border-blue-500/20 p-6">
        <h2 class="text-2xl font-bold text-white">Halo, {{ $user->name }}! 👋</h2>
        <p class="text-gray-300 mt-1 text-sm">Kelas <span class="text-blue-300 font-semibold">{{ $user->class ?? '-' }}</span> • Jurusan <span class="text-violet-300 font-semibold">{{ $user->major ?? '-' }}</span></p>
    </div>

    @php $pct = $totalTasks > 0 ? round($approvedCount/$totalTasks*100) : 0; @endphp
    <div class="card">
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-semibold text-gray-300">Progress SKL</span>
            <span class="text-sm font-bold text-blue-400">{{ $approvedCount }}/{{ $totalTasks }} disetujui</span>
        </div>
        <div class="w-full bg-gray-800 rounded-full h-2.5">
            <div class="bg-gradient-to-r from-blue-500 to-violet-500 h-2.5 rounded-full" style="width:{{ $pct }}%"></div>
        </div>
        <p class="text-xs text-gray-500 mt-1.5">{{ $pct }}% selesai</p>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @forelse($grouped as $subject => $tasks)
    @php $c = $colorMap[$subject] ?? 'blue'; @endphp
    <div>
        <h3 class="text-base font-bold text-white mb-3">{{ $subject }}</h3>
        <div class="space-y-2">
            @foreach($tasks as $task)
            @php
                $sub    = $latestSubs->get($task->id);
                $status = $sub?->status ?? 'not_submitted';
            @endphp
            <div class="rounded-xl border {{ $colors[$c] ?? $colors['blue'] }} px-4 py-3 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-2 h-2 rounded-full flex-shrink-0 {{ match($status){ 'approved'=>'bg-emerald-400','rejected'=>'bg-red-400','pending'=>'bg-amber-400',default=>'bg-gray-600' } }}"></div>
                    <div class="min-w-0">
                        <p class="text-white font-semibold text-sm truncate">{{ $task->task_name }}</p>
                        <p class="text-xs {{ match($status){ 'approved'=>'text-emerald-400','rejected'=>'text-red-400','pending'=>'text-amber-400',default=>'text-gray-500' } }}">
                            @if($sub)
                                {{ $sub->status_label }}{{ $sub->grade ? ' – Nilai: '.$sub->grade : '' }}
                                @if($sub->comment && $sub->status==='rejected') · {{ Str::limit($sub->comment,60) }} @endif
                            @else
                                Belum ada submission
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    @if($sub)
                        <a href="{{ route('student.history',$task) }}" class="btn-ghost py-1.5 px-3 text-xs">Riwayat</a>
                    @endif
                    <a href="{{ route('student.submit',$task) }}" class="btn-primary py-1.5 px-3 text-xs">
                        {{ $sub ? 'Submit Lagi' : 'Submit' }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="card text-center py-12">
        <p class="text-gray-400 text-sm">Belum ada task yang tersedia. Hubungi guru Anda.</p>
    </div>
    @endforelse
</div>
@endsection
