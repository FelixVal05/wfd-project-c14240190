@extends('seller.base')
@section('title', 'Verify OTP')
@section('subtitle', 'OTP Verification')
@section('caption', 'Confirm your mode switch')

@section('content')
<div class="max-w-md mt-6 mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <div class="flex justify-center mb-6">
            <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center">
                <span class="text-3xl">🔄</span>
            </div>
        </div>

        <h3 class="text-center font-bold text-slate-800 text-lg mb-2">Confirm Mode Switch</h3>
        <p class="text-center text-sm text-slate-500 mb-6">
            We sent a 6-digit code to<br>
            <span class="font-semibold text-slate-800">{{ auth()->user()->email }}</span>
            <br><span class="text-xs text-slate-400">Valid for 5 minutes</span>
        </p>

        @if($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('seller.switch_role.verify') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2 text-center">Enter OTP Code</label>
                <input type="text" name="code" maxlength="6" placeholder="000000" required
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-center tracking-[0.5em] text-2xl font-bold focus:outline-none focus:border-blue-500 transition">
            </div>
            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                Verify & Switch
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-4">
            Didn't receive the code? Check your spam folder.
        </p>
    </div>
</div>
@endsection