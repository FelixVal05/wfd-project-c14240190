@extends('user.base')
@section('title', 'Dashboard')
@section('subtitle', 'Dashboard')
@section('caption')
    Welcome back, {{ auth()->user()->name }}
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-slate-500">Wallet Balance</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-1">
            Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}
        </p>
        <a href="{{ route('user.topup.form') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline">+ Top Up</a>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-slate-500">Account Mode</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-1 capitalize">{{ auth()->user()->role }}</p>
        <a href="{{ route('user.switch_role') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline">Switch Mode</a>
    </div>
</div>
@endsection