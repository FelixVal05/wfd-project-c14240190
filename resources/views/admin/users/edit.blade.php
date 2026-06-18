@extends('admin.base')
@section('title', 'Edit User')
@section('subtitle', 'Edit User')
@section('caption')Editing {{ $user->name }}@endsection

@section('content')
<div class="max-w-lg mt-6 mx-auto">
    @if($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">{{ $errors->first() }}</div>
    @endif

    {{-- User Info Card --}}
    <div class="bg-white rounded-2xl shadow p-6 mb-4 flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center text-2xl font-extrabold text-blue-600">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <p class="font-bold text-slate-800">{{ $user->name }}</p>
            <p class="text-sm text-slate-500">{{ $user->email }}</p>
            @php
                $badge = match($user->role) {
                    'customer_support' => 'bg-green-100 text-green-700',
                    'seller' => 'bg-blue-100 text-blue-700',
                    default => 'bg-slate-100 text-slate-600',
                };
            @endphp
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }} mt-1 inline-block">
                {{ $user->role === 'customer_support' ? 'Customer Support' : ucfirst($user->role) }}
            </span>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow p-8">
        <h3 class="font-bold text-slate-800 text-lg mb-6">Edit Details</h3>
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Role</label>
                <select name="role" class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50">
                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                    <option value="customer_support" {{ $user->role === 'customer_support' ? 'selected' : '' }}>Customer Support</option>
                </select>
            </div>

            <div class="border-t border-slate-100 pt-4 mt-4 mb-4">
                <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-4">Change Password</p>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">
                        New Password
                        <span class="text-slate-400 font-normal">(leave blank to keep current)</span>
                    </label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Confirm New Password</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••"
                        class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50 focus:bg-white">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection