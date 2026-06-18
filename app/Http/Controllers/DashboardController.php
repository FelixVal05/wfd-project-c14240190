<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Edition;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $brandDistribution = DB::table('brands')
            ->join('editions', 'brands.id', '=', 'editions.brand_id')
            ->join('products', 'editions.id', '=', 'products.edition_id')
            ->select('brands.name_brand', DB::raw('count(products.id) as total'))
            ->groupBy('brands.name_brand')
            ->get();

        $rarityDistribution = DB::table('products')
            ->select('rarity_product', DB::raw('count(*) as total'))
            ->groupBy('rarity_product')
            ->get();

        $editionsPerBrand = DB::table('brands')
            ->join('editions', 'brands.id', '=', 'editions.brand_id')
            ->select('brands.name_brand', DB::raw('count(editions.id) as total_editions'))
            ->groupBy('brands.name_brand')
            ->orderBy('total_editions', 'desc')
            ->take(5)
            ->get();

        $avgProductsPerEdition = DB::table('editions')
            ->leftJoin('products', 'editions.id', '=', 'products.edition_id')
            ->select('editions.name_edition', DB::raw('count(products.id) as total_products'))
            ->groupBy('editions.id', 'editions.name_edition')
            ->take(10) // Batasi 10 edisi teratas saja agar tidak kepenuhan
            ->get();

        $stats = [
            'total_brands'   => Brand::count(),
            'total_editions' => Edition::count(),
            'total_products' => Product::count(),
        ];

        return view('admin.dashboard', compact(
            'brandDistribution', 
            'rarityDistribution', 
            'editionsPerBrand',
            'avgProductsPerEdition',
            'stats'
        ));
    }
}