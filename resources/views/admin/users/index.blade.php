@extends('admin.base')
@section('title', 'User Management')
@section('subtitle', 'User Management')
@section('caption', 'Manage all users')

@section('search')
<form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name..."
        class="border border-slate-600 bg-slate-800 text-white rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <select name="role" class="border border-slate-600 bg-slate-800 text-white rounded-lg px-3 py-1.5 text-sm">
        <option value="">All Roles</option>
        <option value="seller" {{ request('role') === 'seller' ? 'selected' : '' }}>Seller</option>
        <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
        <option value="customer_support" {{ request('role') === 'customer_support' ? 'selected' : '' }}>Customer Support</option>
    </select>
    <button type="submit" class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">Filter</button>
</form>
@endsection

@section('content')
@if(session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">{{ $errors->first() }}</div>
@endif

{{-- Summary --}}
@php
    $total = $users->count();
    $sellers = $users->where('role', 'seller')->count();
    $cs = $users->where('role', 'customer_support')->count();
@endphp
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Total Users</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $total }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-purple-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Sellers</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $sellers }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Customer Support</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $cs }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-800">All Users</h3>
        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-xs font-semibold hover:bg-blue-700 transition">
            + Add User
        </a>
    </div>
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-50 text-xs uppercase text-slate-400 tracking-wide">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Name</th>
                <th class="px-6 py-3">Email</th>
                <th class="px-6 py-3">Role</th>
                <th class="px-6 py-3">Balance</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            @php
                $badge = match($user->role) {
                    'admin' => 'bg-red-100 text-red-700',
                    'seller' => 'bg-blue-100 text-blue-700',
                    'customer_support' => 'bg-green-100 text-green-700',
                    default => 'bg-slate-100 text-slate-600',
                };
            @endphp
            <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
                <td class="px-6 py-3.5 text-slate-400 text-xs">{{ $loop->iteration }}</td>
                <td class="px-6 py-3.5">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span class="font-semibold text-slate-800">{{ $user->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-3.5 text-slate-500">{{ $user->email }}</td>
                <td class="px-6 py-3.5">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                        {{ $user->role === 'customer_support' ? 'CS' : ucfirst($user->role) }}
                    </span>
                </td>
                <td class="px-6 py-3.5 font-semibold text-slate-800">Rp {{ number_format($user->wallet->balance ?? 0, 0, ',', '.') }}</td>
                <td class="px-6 py-3.5">
                    @if($user->role !== 'admin')
                    <div class="flex gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                            class="text-xs bg-yellow-50 text-yellow-700 border border-yellow-200 px-2.5 py-1 rounded-lg hover:bg-yellow-100 transition">Edit</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                            onsubmit="return confirm('Delete this user?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs bg-red-50 text-red-700 border border-red-200 px-2.5 py-1 rounded-lg hover:bg-red-100 transition">Delete</button>
                        </form>
                    </div>
                    @else
                    <span class="text-xs text-slate-400">—</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    <p class="text-2xl mb-2">👥</p>
                    <p class="font-medium">No users found</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection