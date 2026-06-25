<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AdminOrdersExport;
use App\Http\Controllers\Controller;
use App\Models\AdminOrder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = AdminOrder::with('seller', 'items.product');

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('seller')) {
            $query->whereHas('seller', fn ($q) => $q->where('name', 'like', '%'.$request->seller.'%'));
        }

        $orders = $query->latest()->get();
        $total = $orders->where('status', 'finished')->sum('total_price');

        return view('admin.reports.index', compact('orders', 'total'));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['from', 'to', 'status', 'seller']);

        return Excel::download(new AdminOrdersExport($filters), 'admin-orders-'.now()->format('Ymd').'.xlsx');
    }
}
