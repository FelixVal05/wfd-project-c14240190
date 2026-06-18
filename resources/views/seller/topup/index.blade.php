@extends('seller.base')
@section('title', 'Top Up History')
@section('subtitle', 'Top Up History')
@section('caption', 'Your wallet top up records')

@section('content')
@if(session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">{{ session('success') }}</div>
@endif

{{-- Summary --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Total Top Up</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">
            Rp {{ number_format($topups->where('status', 'success')->sum('amount'), 0, ',', '.') }}
        </p>
    </div>
    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Total Transactions</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $topups->count() }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-800">Transaction History</h3>
        <a href="{{ route('seller.topup.form') }}"
            class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-xs font-semibold hover:bg-blue-700 transition">
            + Top Up
        </a>
    </div>
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-50 text-xs uppercase text-slate-400 tracking-wide">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Amount</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topups as $t)
            <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
                <td class="px-6 py-3.5 text-slate-400 text-xs">{{ $loop->iteration }}</td>
                <td class="px-6 py-3.5 font-bold text-slate-800">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                <td class="px-6 py-3.5">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $t->status === 'success' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($t->status) }}
                    </span>
                </td>
                <td class="px-6 py-3.5 text-slate-500">{{ $t->created_at->format('d M Y, H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                    <p class="text-2xl mb-2">💳</p>
                    <p class="font-medium">No top up history yet</p>
                    <a href="{{ route('seller.topup.form') }}" class="mt-2 inline-block text-blue-600 text-sm hover:underline">Make your first top up</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection