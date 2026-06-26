@extends('user.base')
@section('title', 'Chat with Seller')
@section('subtitle', 'Chat with Seller')
@section('caption'){{ $stock->product->name_product }} — {{ $stock->seller->name }}@endsection

@section('content')
<div class="max-w-2xl mt-2 mx-auto">
    <div class="bg-white rounded-2xl shadow overflow-hidden flex flex-col h-[600px]">
        {{-- Header --}}
        <div class="bg-slate-900 px-5 py-4 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                {{ strtoupper(substr($stock->seller->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-white font-semibold text-sm">{{ $stock->seller->name }}</p>
                <p class="text-slate-400 text-xs">{{ $stock->product->name_product }}</p>
            </div>
        </div>

        {{-- Messages --}}
        <div id="messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50">
            <div class="text-center text-xs text-slate-400 py-2">Start of conversation</div>
        </div>

        {{-- Input --}}
        <div class="border-t border-slate-100 bg-white p-4">
            <div class="flex gap-2 items-center">
                <input type="text" id="messageInput" placeholder="Ask about this product..."
                    class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-blue-500 transition bg-slate-50">
                <button onclick="sendMessage()"
                    class="bg-blue-600 text-white w-10 h-10 rounded-xl flex items-center justify-center hover:bg-blue-700 transition flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const stockId = {{ $stock->id }};
const myId = {{ auth()->id() }};
let lastCount = 0;

function timeAgo(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
}

function renderMessages(messages) {
    const container = document.getElementById('messages');
    if (messages.length === lastCount) return;
    lastCount = messages.length;

    const msgs = messages.map(m => `
        <div class="flex ${m.sender_id === myId ? 'justify-end' : 'justify-start'} gap-2">
            ${m.sender_id !== myId ? `
                <div class="w-7 h-7 rounded-full bg-slate-300 flex items-center justify-center text-xs font-bold text-slate-600 flex-shrink-0 mt-1">
                    ${m.sender.name.charAt(0).toUpperCase()}
                </div>` : ''}
            <div class="max-w-xs">
                <div class="${m.sender_id === myId ? 'bg-blue-600 text-white rounded-2xl rounded-br-sm' : 'bg-white text-slate-800 rounded-2xl rounded-bl-sm shadow-sm'} px-4 py-2.5 text-sm">
                    <p>${m.message}</p>
                </div>
                <p class="text-xs text-slate-400 mt-1 ${m.sender_id === myId ? 'text-right' : 'text-left'}">${timeAgo(m.created_at)}</p>
            </div>
        </div>
    `).join('');

    container.innerHTML = `<div class="text-center text-xs text-slate-400 py-2">Start of conversation</div>` + msgs;
    container.scrollTop = container.scrollHeight;
}

function poll() {
    fetch('{{ route('user.messages.poll', $stock->id) }}')
        .then(r => r.json())
        .then(renderMessages);
}

function sendMessage() {
    const input = document.getElementById('messageInput');
    if (!input.value.trim()) return;

    fetch('{{ route('user.messages.send', $stock->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: input.value })
    }).then(() => {
        input.value = '';
        poll();
    });
}

document.getElementById('messageInput').addEventListener('keypress', e => {
    if (e.key === 'Enter') sendMessage();
});

poll();
setInterval(poll, 3000);
</script>
@endsection