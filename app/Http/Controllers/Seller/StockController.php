<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerStock;

class StockController extends Controller
{
    public function index()
    {
        $stocks = SellerStock::where('seller_id', auth()->id())
            ->with('product.images')
            ->get();

        return view('seller.stocks.index', compact('stocks'));
    }
}
