@extends('seller.base')
@section('title', 'Seller Dashboard')
@section('subtitle', 'Dashboard')
@section('caption')
    Welcome, {{ auth()->user()->name }} — Seller Mode
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-slate-500">Wallet Balance</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-1">
            Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}
        </p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-slate-500">Account Mode</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-1 capitalize">Seller</p>
    </div>
</div>
@endsection