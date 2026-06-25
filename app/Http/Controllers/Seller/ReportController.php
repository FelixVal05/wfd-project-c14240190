<?php

namespace App\Http\Controllers\Seller;

use App\Exports\SellerOrdersExport;
use App\Http\Controllers\Controller;
use App\Models\SellerOrder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = SellerOrder::with('user', 'items.sellerStock.product')
            ->where('seller_id', auth()->id())
            ->where('payment_verified', true);

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('product')) {
            $query->whereHas('items.sellerStock.product', fn ($q) => $q->where('name_product', 'like', '%'.$request->product.'%'));
        }

        $orders = $query->latest()->get();
        $total = $orders->where('status', 'finished')->sum('total_price');

        return view('seller.reports.index', compact('orders', 'total'));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['from', 'to', 'status', 'product']);

        return Excel::download(new SellerOrdersExport($filters, auth()->id()), 'seller-orders-'.now()->format('Ymd').'.xlsx');
    }
}
