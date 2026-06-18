@extends('admin.base')
@section('title', 'Add User')
@section('subtitle', 'Add User')
@section('caption', 'Create a new user account')

@section('content')
<div class="max-w-lg mt-6 mx-auto">
    @if($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">{{ $errors->first() }}</div>
    @endif

    <div class="bg-white rounded-2xl shadow p-8">
        <h3 class="font-bold text-slate-800 text-lg mb-6">Account Details</h3>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    placeholder="Full name"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="email@example.com"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Role</label>
                <select name="role" class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50">
                    <option value="user">User</option>
                    <option value="customer_support">Customer Support</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" required
                    placeholder="Min. 8 characters"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
            </div>
            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    placeholder="Repeat password"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                Create User
            </button>
        </form>
    </div>
</div>
@endsection