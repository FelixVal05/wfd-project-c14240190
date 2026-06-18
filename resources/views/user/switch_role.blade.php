@extends('user.base')
@section('title', 'Switch Mode')
@section('subtitle', 'Switch Account Mode')
@section('caption', 'Toggle between user and seller mode')

@section('content')
<div class="max-w-md mt-6 mx-auto">

    {{-- Mode Cards --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow p-5 border-2 {{ auth()->user()->role === 'user' ? 'border-blue-500' : 'border-slate-100' }}">
            <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-1">Current</p>
            <p class="text-lg font-extrabold text-slate-800 capitalize">{{ auth()->user()->role }}</p>
            @if(auth()->user()->role === 'user')
                <span class="text-xs text-blue-600 font-semibold">● Active</span>
            @endif
        </div>
        <div class="bg-white rounded-2xl shadow p-5 border-2 {{ auth()->user()->role === 'seller' ? 'border-blue-500' : 'border-slate-100' }}">
            <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-1">Switch To</p>
            <p class="text-lg font-extrabold text-blue-600 capitalize">{{ auth()->user()->role === 'seller' ? 'user' : 'seller' }}</p>
            <span class="text-xs text-slate-400 font-semibold">○ Inactive</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow p-8">
        @if($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">{{ $errors->first() }}</div>
        @endif

        <p class="text-sm text-slate-500 mb-6 text-center">
            Confirm your password to switch to
            <span class="font-bold text-blue-600 capitalize">{{ auth()->user()->role === 'seller' ? 'user' : 'seller' }}</span> mode.
        </p>

        <form method="POST" action="{{ route('user.switch_role.submit') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Confirm Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                Send OTP →
            </button>
        </form>
    </div>
</div>
@endsection