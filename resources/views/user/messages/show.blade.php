@extends('user.base')
@section('title', 'Chat with Seller')
@section('subtitle', 'Chat with Seller')
@section('caption'){{ $stock->product->name_product }} — {{ $stock->seller->name }}@endsection

@section('content')
<div class="max-w-2xl mt-2">
    <div class="bg-white rounded-xl shadow flex flex-col h-[600px]">
        <div id="messages" class="flex-1 overflow-y-auto p-4 space-y-3"></div>
        <div class="border-t border-slate-100 p-4">
            <div class="flex gap-2">
                <input type="text" id="messageInput" placeholder="Ask about this product..."
                    class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button onclick="sendMessage()"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">Send</button>
            </div>
        </div>
    </div>
</div>

<script>
const stockId = {{ $stock->id }};
const myId = {{ auth()->id() }};
let lastCount = 0;

function renderMessages(messages) {
    const container = document.getElementById('messages');
    if (messages.length === lastCount) return;
    lastCount = messages.length;
    container.innerHTML = messages.map(m => `
        <div class="flex ${m.sender_id === myId ? 'justify-end' : 'justify-start'}">
            <div class="${m.sender_id === myId ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-800'} rounded-xl px-4 py-2 max-w-xs text-sm">
                <p class="text-xs font-semibold mb-1 opacity-70">${m.sender.name}</p>
                <p>${m.message}</p>
            </div>
        </div>
    `).join('');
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