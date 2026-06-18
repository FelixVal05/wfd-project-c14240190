@extends('seller.base')
@section('title', 'Top Up')
@section('subtitle', 'Top Up Balance')
@section('caption', 'Add funds to your wallet')

@section('content')
<div class="max-w-lg mt-6 mx-auto">
    {{-- Balance Card --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl shadow-lg p-6 mb-6 text-white">
        <p class="text-sm text-blue-100">Current Balance</p>
        <p class="text-4xl font-extrabold mt-1 tracking-tight">
            Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}
        </p>
        <p class="text-xs text-blue-200 mt-2">{{ auth()->user()->email }}</p>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
        @if($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('seller.topup.submit') }}">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-3">Select Amount</label>
                <div class="grid grid-cols-3 gap-2 mb-3">
                    @foreach([50000, 100000, 200000, 500000, 1000000, 2000000] as $nominal)
                        <button type="button"
                            onclick="setAmount({{ $nominal }}, this)"
                            class="nominal-btn border-2 border-slate-200 rounded-xl py-2.5 text-xs font-bold text-slate-600 hover:border-blue-400 hover:bg-blue-50 hover:text-blue-600 transition">
                            Rp {{ number_format($nominal, 0, ',', '.') }}
                        </button>
                    @endforeach
                </div>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-400 font-semibold">Rp</span>
                    <input type="number" name="amount" id="amount" placeholder="Custom amount" min="10000"
                        class="w-full border-2 border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-0 focus:border-blue-500 transition">
                </div>
                <p class="text-xs text-slate-400 mt-1.5">Minimum top up Rp 10.000</p>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Confirm Password</label>
                <input type="password" name="password" required placeholder="Enter your password"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-0 focus:border-blue-500 transition">
                <p class="text-xs text-slate-400 mt-1.5">We'll send an OTP to your email after this.</p>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                Send OTP →
            </button>
        </form>
    </div>
</div>

<script>
function setAmount(value, btn) {
    document.getElementById('amount').value = value;
    document.querySelectorAll('.nominal-btn').forEach(b => {
        b.classList.remove('border-blue-500', 'bg-blue-50', 'text-blue-600');
        b.classList.add('border-slate-200', 'text-slate-600');
    });
    btn.classList.add('border-blue-500', 'bg-blue-50', 'text-blue-600');
    btn.classList.remove('border-slate-200', 'text-slate-600');
}
</script>
@endsection