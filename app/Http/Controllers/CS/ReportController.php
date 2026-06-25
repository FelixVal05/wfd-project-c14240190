<?php

namespace App\Http\Controllers\CS;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('reporter', 'sellerStock.product', 'sellerStock.seller')
            ->latest()->get();

        return view('cs.reports.index', compact('reports'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:reviewed,dismissed']);
        Report::findOrFail($id)->update(['status' => $request->status]);

        return back()->with('success', 'Report status updated.');
    }
}
