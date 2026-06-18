@extends('cs.base')
@section('title', 'CS Dashboard')
@section('subtitle', 'Dashboard')
@section('caption')Welcome, {{ auth()->user()->name }}@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-2">
    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-blue-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Open Chats</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-2">
            {{ \App\Models\SupportChat::where('status', 'open')->count() }}
        </p>
        <a href="{{ route('cs.chats.index') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline font-semibold">View Chats →</a>
    </div>
    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-yellow-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Pending Reports</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-2">
            {{ \App\Models\Report::where('status', 'pending')->count() }}
        </p>
        <a href="{{ route('cs.reports.index') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline font-semibold">View Reports →</a>
    </div>
    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-red-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Active Bans</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-2">
            {{ \App\Models\Ban::where('banned_until', '>', now())->count() }}
        </p>
        <a href="{{ route('cs.bans.index') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline font-semibold">View Bans →</a>
    </div>
</div>
@endsection