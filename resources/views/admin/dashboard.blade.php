@extends('admin.base')
@section('title')
Dashboard page
@endsection
@section('content')
@section('caption')
Welcome back, {{ auth()->user()->name }}
@endsection
@section('subtitle')
Dashboard and Analytics
@endsection

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-[2rem] p-6 text-white shadow-md">
        <p class="text-blue-200 text-xs font-black uppercase tracking-widest mb-1">Total Brands</p>
        <h2 class="text-4xl font-black mb-2">{{ $stats['total_brands'] }}</h2>
        <p class="text-xs text-blue-100">Registered active brands</p>
    </div>

    <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-[2rem] p-6 text-white shadow-md">
        <p class="text-purple-200 text-xs font-black uppercase tracking-widest mb-1">Total Editions</p>
        <h2 class="text-4xl font-black mb-2">{{ $stats['total_editions'] }}</h2>
        <p class="text-xs text-purple-100">Product series & collections</p>
    </div>

    <div class="bg-slate-900 rounded-[2rem] p-6 text-white shadow-md border border-slate-800">
        <p class="text-slate-400 text-xs font-black uppercase tracking-widest mb-1">Total Products / Items</p>
        <h2 class="text-4xl font-black mb-2">{{ $stats['total_products'] }}</h2>
        <p class="text-xs text-slate-500">Total overall inventory size</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <h5 class="text-lg font-bold text-slate-900 mb-2">Product Distribution by Brand</h5>
        <p class="text-xs text-slate-500 mb-4">Comparison of items count per brand</p>
        <div id="brand-chart"></div>
    </div>

    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <h5 class="text-lg font-bold text-slate-900 mb-2">Product Rarity Breakdown</h5>
        <p class="text-xs text-slate-500 mb-4">Stock proportion based on item rarity</p>
        <div id="rarity-chart"></div>
    </div>

    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <h5 class="text-lg font-bold text-slate-900 mb-2">Top Brands by Editions</h5>
        <p class="text-xs text-slate-500 mb-4">Brands with the highest number of release series</p>
        <div id="brand-editions-chart"></div>
    </div>

    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <h5 class="text-lg font-bold text-slate-900 mb-2">Items per Edition</h5>
        <p class="text-xs text-slate-500 mb-4">Volume of products tracked in each edition</p>
        <div id="edition-products-chart"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // --- CHART 1: Brand Distribution ---
    const brandData = @json($brandDistribution);
    var optionsBrand = {
        series: brandData.map(item => item.total),
        labels: brandData.map(item => item.name_brand),
        chart: { type: 'donut', height: 320 },
        colors: ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444'],
        legend: { position: 'bottom' },
        plotOptions: { pie: { donut: { size: '70%' } } }
    };
    new ApexCharts(document.querySelector("#brand-chart"), optionsBrand).render();

    // --- CHART 2: Product Rarity ---
    const rarityData = @json($rarityDistribution);
    var optionsRarity = {
        series: rarityData.map(item => item.total),
        labels: rarityData.map(item => item.rarity_product),
        chart: { type: 'pie', height: 320 },
        colors: ['#64748b', '#3b82f6', '#facc15', '#ec4899'], 
        legend: { position: 'bottom' }
    };
    new ApexCharts(document.querySelector("#rarity-chart"), optionsRarity).render();

    // --- CHART 3: Top Brands by Editions (Horizontal Bar) ---
    const brandEditionsData = @json($editionsPerBrand);
    var optionsBrandEditions = {
        series: [{
            name: 'Total Editions',
            data: brandEditionsData.map(item => item.total_editions)
        }],
        chart: { type: 'bar', height: 320, toolbar: { show: false } },
        plotOptions: { bar: { borderRadius: 6, horizontal: true } },
        colors: ['#8b5cf6'],
        xaxis: { categories: brandEditionsData.map(item => item.name_brand) },
        grid: { borderColor: '#f1f5f9' }
    };
    new ApexCharts(document.querySelector("#brand-editions-chart"), optionsBrandEditions).render();

    // --- CHART 4: Products per Edition (Vertical Bar) ---
    const editionProductsData = @json($avgProductsPerEdition);
    var optionsEditionProducts = {
        series: [{
            name: 'Total Products',
            data: editionProductsData.map(item => item.total_products)
        }],
        chart: { type: 'bar', height: 320, toolbar: { show: false } },
        plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
        colors: ['#10b981'],
        xaxis: { 
            categories: editionProductsData.map(item => item.name_edition),
            labels: { rotate: -45, style: { fontSize: '10px' } }
        },
        grid: { borderColor: '#f1f5f9' }
    };
    new ApexCharts(document.querySelector("#edition-products-chart"), optionsEditionProducts).render();
</script>
@endsection