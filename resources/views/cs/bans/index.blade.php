@extends('cs.base')
@section('title', 'Ban Management')
@section('subtitle', 'Ban Management')
@section('caption', 'Manage user bans')

@section('content')
@if(session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl shadow overflow-hidden mt-2">
    <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">All Users</h3>
    </div>
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-50 text-xs uppercase text-slate-400 tracking-wide">
            <tr>
                <th class="px-6 py-3">User</th>
                <th class="px-6 py-3">Email</th>
                <th class="px-6 py-3">Role</th>
                <th class="px-6 py-3">Ban Status</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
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
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 capitalize">{{ $user->role }}</span>
                </td>
                <td class="px-6 py-3.5">
                    @if($user->ban)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                            Banned until {{ $user->ban->banned_until->format('d M Y H:i') }}
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Active</span>
                    @endif
                </td>
                <td class="px-6 py-3.5">
                    @if($user->ban)
                        <form method="POST" action="{{ route('cs.bans.unban', $user->id) }}">
                            @csrf
                            <button type="submit" class="text-xs bg-green-50 text-green-700 border border-green-200 px-2.5 py-1 rounded-lg hover:bg-green-100 transition">Unban</button>
                        </form>
                    @else
                        <button onclick="openBanModal({{ $user->id }}, '{{ $user->name }}')"
                            class="text-xs bg-red-50 text-red-700 border border-red-200 px-2.5 py-1 rounded-lg hover:bg-red-100 transition">Ban</button>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    <p class="text-2xl mb-2">👥</p>
                    <p class="font-medium">No users found.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Ban Modal --}}
<div id="banModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md">
        <h3 class="font-bold text-slate-800 text-lg mb-1">Ban User</h3>
        <p class="text-sm text-slate-500 mb-4">Banning: <span id="banUserName" class="font-semibold text-slate-800"></span></p>
        <form method="POST" id="banForm">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Reason</label>
                <textarea name="reason" rows="3" required placeholder="Describe the reason..."
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-red-400 transition"></textarea>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Duration (days)</label>
                <input type="number" name="days" min="1" max="365" value="7" required
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-red-400 transition">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-red-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-red-700 transition">Confirm Ban</button>
                <button type="button" onclick="closeBanModal()" class="flex-1 bg-slate-100 text-slate-700 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-200 transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openBanModal(userId, userName) {
    document.getElementById('banUserName').textContent = userName;
    document.getElementById('banForm').action = '/cs/bans/' + userId;
    document.getElementById('banModal').classList.remove('hidden');
}
function closeBanModal() {
    document.getElementById('banModal').classList.add('hidden');
}
</script>
@endsection