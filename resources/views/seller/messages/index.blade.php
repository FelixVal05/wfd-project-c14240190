@extends('seller.base')
@section('title', 'Messages')
@section('subtitle', 'Messages')
@section('caption', 'Conversations from your customers')

@section('content')
<div class="bg-white rounded-xl shadow overflow-hidden mt-2">
    <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">All Conversations</h3>
    </div>
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-50 text-xs uppercase text-slate-400 tracking-wide">
            <tr>
                <th class="px-6 py-3">Customer</th>
                <th class="px-6 py-3">Product</th>
                <th class="px-6 py-3">Last Message</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($chats as $msg)
            @php
                $customerId = $msg->sender_id === auth()->id() ? $msg->receiver_id : $msg->sender_id;
                $customerName = $msg->sender_id === auth()->id() ? ($msg->receiver->name ?? '-') : $msg->sender->name;
            @endphp
            <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
                <td class="px-6 py-3.5">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                            {{ strtoupper(substr($customerName, 0, 1)) }}
                        </div>
                        <span class="font-semibold text-slate-800">{{ $customerName }}</span>
                    </div>
                </td>
                <td class="px-6 py-3.5 text-slate-600">{{ $msg->sellerStock->product->name_product }}</td>
                <td class="px-6 py-3.5 text-slate-400 truncate max-w-xs">{{ $msg->message }}</td>
                <td class="px-6 py-3.5">
                    <a href="{{ route('seller.messages.show', [$msg->seller_stock_id, $customerId]) }}"
                        class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1 rounded-lg text-xs font-semibold transition">
                        Reply →
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                    <p class="text-2xl mb-2">💬</p>
                    <p class="font-medium">No messages yet</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection