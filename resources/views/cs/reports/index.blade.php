@extends('cs.base')
@section('title', 'Product Reports')
@section('subtitle', 'Product Reports')
@section('caption', 'Review reported products')

@section('content')
@if(session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 p-3 rounded">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden mt-2">
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-100 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-3">Reporter</th>
                <th class="px-6 py-3">Product</th>
                <th class="px-6 py-3">Seller</th>
                <th class="px-6 py-3">Reason</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
            @php
                $badge = match($report->status) {
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'reviewed' => 'bg-green-100 text-green-700',
                    'dismissed' => 'bg-slate-100 text-slate-500',
                };
            @endphp
            <tr class="border-t border-slate-100">
                <td class="px-6 py-3">{{ $report->reporter->name }}</td>
                <td class="px-6 py-3">{{ $report->sellerStock->product->name_product }}</td>
                <td class="px-6 py-3">{{ $report->sellerStock->seller->name }}</td>
                <td class="px-6 py-3 max-w-xs truncate">{{ $report->reason }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 rounded text-xs font-semibold {{ $badge }}">{{ ucfirst($report->status) }}</span>
                </td>
                <td class="px-6 py-3">
                    @if($report->status === 'pending')
                    <form method="POST" action="{{ route('cs.reports.status', $report->id) }}" class="flex gap-2">
                        @csrf
                        <button name="status" value="reviewed" type="submit"
                            class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded hover:bg-green-200">Reviewed</button>
                        <button name="status" value="dismissed" type="submit"
                            class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded hover:bg-slate-200">Dismiss</button>
                    </form>
                    @else
                        <span class="text-xs text-slate-400">—</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No reports yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection