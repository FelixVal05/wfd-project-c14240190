@extends('user.base')
@section('title', 'Checkout')
@section('subtitle', 'Checkout')
@section('caption', 'Review your order before submitting')

@section('content')
<div class="max-w-xl mt-2 mx-auto">

    {{-- Balance Check Banner --}}
    @if(auth()->user()->wallet->balance < $total)
    <div class="mb-4 bg-red-50 border border-red-200 rounded-xl p-4 flex items-center gap-3">
        <span class="text-xl">⚠️</span>
        <div>
            <p class="text-sm font-bold text-red-700">Insufficient Balance</p>
            <p class="text-xs text-red-500 mt-0.5">Please top up your wallet before placing this order.</p>
        </div>
        <a href="{{ route('user.topup.form') }}" class="ml-auto text-xs bg-red-600 text-white px-3 py-1.5 rounded-lg font-semibold hover:bg-red-700 transition">Top Up</a>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Order Summary</h3>
        </div>

        {{-- Items --}}
        <div class="border border-slate-100 rounded-xl overflow-hidden mx-6 mt-4">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-center">Qty</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr class="border-t border-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $item['stock']->product->name_product }}</td>
                        <td class="px-4 py-3 text-center text-slate-500">{{ $item['quantity'] }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="px-6 py-4 mt-2 space-y-2">
            <div class="flex justify-between text-sm text-slate-500">
                <span>Your Balance</span>
                <span class="{{ auth()->user()->wallet->balance < $total ? 'text-red-500 font-bold' : 'text-slate-700' }}">
                    Rp {{ number_format(auth()->user()->wallet->balance, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between items-center bg-slate-50 rounded-xl px-4 py-3">
                <span class="font-bold text-slate-700">Total</span>
                <span class="font-extrabold text-slate-800 text-lg">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- After pay balance --}}
        @if(auth()->user()->wallet->balance >= $total)
        <div class="px-6 pb-2">
            <p class="text-xs text-slate-400 text-right">
                Balance after payment:
                <span class="font-semibold text-slate-600">
                    Rp {{ number_format(auth()->user()->wallet->balance - $total, 0, ',', '.') }}
                </span>
            </p>
        </div>
        @endif

        {{-- Submit --}}
        <div class="px-6 pb-6 mt-2">
            <form method="POST" action="{{ route('user.shop.submit') }}">
                @csrf
                <button type="submit" {{ auth()->user()->wallet->balance < $total ? 'disabled' : '' }}
                    class="w-full bg-blue-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    Confirm Order →
                </button>
            </form>
        </div>
    </div>
</div>
@endsection