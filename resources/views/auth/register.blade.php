@extends('auth.base')

@section('title', 'Register')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-slate-50">
    <div class="w-full max-w-md px-4 py-8">
        {{-- Logo --}}
        <div class="flex flex-col items-center mb-8">
            <img src="{{ Vite::asset('resources/assets/blokees_logo.jpeg') }}" class="h-16 w-16 rounded-2xl shadow-md mb-3">
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Blokees</h1>
            <p class="text-slate-400 text-sm mt-1">Create your account</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">
            @if($errors->any())
                <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        placeholder="Your full name"
                        class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        placeholder="you@example.com"
                        class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                        placeholder="Min. 8 characters"
                        class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        placeholder="Repeat your password"
                        class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                    Create Account
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Sign in</a>
                </p>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">© {{ date('Y') }} Blokees. All rights reserved.</p>
    </div>
</div>
@endsection