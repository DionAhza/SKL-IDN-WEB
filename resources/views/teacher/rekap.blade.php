@extends('layouts.app')
@section('title','Rekap Data SKL')
@section('page-title','Rekap Data SKL')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Rekap Data Siswa</h2>
            <p class="text-gray-400 text-sm mt-0.5">{{ $rows->total() }} data (latest per task per siswa)</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa..." class="form-input text-sm py-2">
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
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1 justify-center text-sm">Filter</button>
            <a href="{{ route('teacher.rekap') }}" class="btn-ghost px-3 text-sm">Reset</a>
        </div>
    </form>

    {{-- Active filter chips --}}
    @if($search || $class || $major || $subject || $status)
    <div class="flex flex-wrap gap-2 text-xs">
        @if($search)<span class="px-2 py-1 bg-blue-900/30 border border-blue-700/40 text-blue-300 rounded-lg">🔍 "{{ $search }}"</span>@endif
        @if($class)<span class="px-2 py-1 bg-violet-900/30 border border-violet-700/40 text-violet-300 rounded-lg">Kelas: {{ $class }}</span>@endif
        @if($major)<span class="px-2 py-1 bg-pink-900/30 border border-pink-700/40 text-pink-300 rounded-lg">Jurusan: {{ $major }}</span>@endif
        @if($subject)<span class="px-2 py-1 bg-emerald-900/30 border border-emerald-700/40 text-emerald-300 rounded-lg">Subject: {{ $subject }}</span>@endif
        @if($status)<span class="px-2 py-1 bg-amber-900/30 border border-amber-700/40 text-amber-300 rounded-lg">Status: {{ ucfirst($status) }}</span>@endif
    </div>
    @endif

    {{-- Table --}}
    <div class="card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 bg-gray-900/60 text-left">
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider">Kelas</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider">Jurusan</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider">Subject</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider">Task</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider">Tgl Terakhir</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider text-center">Nilai</th>
                        <th class="px-4 py-3 text-gray-400 font-semibold text-xs uppercase tracking-wider text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @forelse($rows as $row)
                    <tr class="hover:bg-gray-800/30 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                                    {{ mb_substr($row->user->name,0,1) }}
                                </div>
                                <span class="text-white font-medium">{{ $row->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-300 text-sm">{{ $row->user->class ?? '–' }}</td>
                        <td class="px-4 py-3">
                            @php $maj = $row->user->major ?? ''; @endphp
                            @if($maj === 'RPL')
                                <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-blue-900/40 text-blue-300 border border-blue-700/30">RPL</span>
                            @elseif($maj === 'TKJ')
                                <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-cyan-900/40 text-cyan-300 border border-cyan-700/30">TKJ</span>
                            @elseif($maj === 'DKV')
                                <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-pink-900/40 text-pink-300 border border-pink-700/30">DKV</span>
                            @else
                                <span class="text-gray-500">–</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-300 text-xs font-medium">{{ $row->subject }}</td>
                        <td class="px-4 py-3">
                            <span class="text-blue-300 text-xs bg-blue-900/30 px-2 py-0.5 rounded-md border border-blue-700/30">{{ $row->task->task_name }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-400 text-xs whitespace-nowrap">{{ $row->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3"><span class="status-badge badge-{{ $row->status }}">{{ ucfirst($row->status) }}</span></td>
                        <td class="px-4 py-3 text-center">
                            @if($row->grade)<span class="text-emerald-400 font-bold">{{ $row->grade }}</span>
                            @else<span class="text-gray-600">–</span>@endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('teacher.submission.show',$row) }}" class="btn-ghost py-1 px-2 text-xs">Review</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-14 text-center">
                            <p class="text-gray-500 text-sm">Tidak ada data ditemukan.</p>
                            <a href="{{ route('teacher.rekap') }}" class="text-blue-400 hover:underline text-xs mt-1 inline-block">Reset filter</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rows->hasPages())
        <div class="px-5 py-4 border-t border-gray-800">{{ $rows->links() }}</div>
        @endif
    </div>
</div>
@endsection
