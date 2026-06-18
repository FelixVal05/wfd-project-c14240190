@extends('cs.base')
@section('title', 'Support Chats')
@section('subtitle', 'Support Chats')
@section('caption', 'Manage customer support conversations')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden mt-2">
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-100 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-3">User</th>
                <th class="px-6 py-3">Last Message</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($chats as $chat)
            <tr class="border-t border-slate-100">
                <td class="px-6 py-3 font-semibold">{{ $chat->user->name }}</td>
                <td class="px-6 py-3 text-slate-500 truncate max-w-xs">
                    {{ $chat->latestMessage?->message ?? 'No messages yet' }}
                </td>
                <td class="px-6 py-3">
                    @if(!$chat->cs_id)
                        <span class="px-2 py-1 rounded text-xs font-semibold bg-yellow-100 text-yellow-700">Unassigned</span>
                    @else
                        <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-700">Assigned</span>
                    @endif
                </td>
                <td class="px-6 py-3">
                    <a href="{{ route('cs.chats.show', $chat->id) }}" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200">Open Chat</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">No chats yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection