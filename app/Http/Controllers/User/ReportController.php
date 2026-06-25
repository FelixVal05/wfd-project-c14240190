<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'seller_stock_id' => 'required|exists:seller_stocks,id',
            'reason' => 'required|string|max:500',
        ]);

        Report::create([
            'reporter_id' => auth()->id(),
            'seller_stock_id' => $request->seller_stock_id,
            'reason' => $request->reason,
        ]);

        return back()->with('success', 'Report submitted successfully.');
    }
}
