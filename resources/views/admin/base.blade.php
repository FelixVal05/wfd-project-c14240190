<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title')</title>
    <style>
        ::-webkit-scrollbar { display: none; }
        * { scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50">

    {{-- Mobile Top Bar --}}
    <div class="sm:hidden fixed top-0 left-0 right-0 z-50 bg-slate-900 px-4 py-3 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
            <img src="{{ Vite::asset('resources/assets/blokees_logo.jpeg') }}" class="h-8 rounded-lg" alt="blokees-logo">
            <span class="text-white font-bold text-lg">Blokees</span>
        </a>
        <div class="text-right">
            <p class="text-xs text-slate-400">Balance</p>
            <p class="text-white font-bold text-sm">Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Desktop Sidebar --}}
    <aside id="sidebar-multi-level-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-slate-900 flex flex-col justify-between">
            <div>
                <a href="/" class="flex items-center ps-2.5 mb-6">
                    <img src="{{ Vite::asset('resources/assets/blokees_logo.jpeg') }}" class="h-10 me-2 rounded-lg shadow-sm" alt="blokees-logo">
                    <span class="self-center text-2xl font-bold text-white whitespace-nowrap tracking-tight">Blokees</span>
                </a>

                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest px-2 mb-2">Main Menu</p>
                <ul class="space-y-1 font-medium">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                            <span>📊 Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.about') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                            <span>📖 About Blokees</span>
                        </a>
                    </li>
                </ul>

                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest px-2 mt-5 mb-2">Catalog</p>
                <ul class="space-y-1 font-medium">
                    <li>
                        <button type="button" class="flex items-center w-full justify-between px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition" aria-controls="dropdown-example" data-collapse-toggle="dropdown-example">
                            <span>🗂️ Management</span>
                            <svg class="w-4 h-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                            </svg>
                        </button>
                        <ul id="dropdown-example" class="hidden mt-1 space-y-1 pl-4">
                            <li>
                                <a href="{{ route('brands.index') }}" class="flex items-center px-3 py-2 text-slate-300 rounded-lg hover:bg-slate-800 hover:text-white transition text-sm">🏷️ Brands</a>
                            </li>
                            <li>
                                <a href="{{ route('editions.index') }}" class="flex items-center px-3 py-2 text-slate-300 rounded-lg hover:bg-slate-800 hover:text-white transition text-sm">📦 Editions</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                            <span>🤖 My Collection</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('news.index') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                            <span>📢 News</span>
                        </a>
                    </li>
                </ul>

                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest px-2 mt-5 mb-2">Operations</p>
                <ul class="space-y-1 font-medium">
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                            <span>🛒 Seller Orders</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                            <span>📊 Reports</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                            <span>👥 Users</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="border-t border-slate-700 pt-4 space-y-1">
                <div class="px-3 py-2 mb-1">
                    <p class="text-xs text-slate-500">Wallet Balance</p>
                    <p class="text-white font-extrabold text-lg">Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('admin.profile') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
                    <span>⚙️ Edit Profile</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-3 py-2 text-red-400 rounded-lg hover:bg-slate-800 transition">
                        <span>🚪 Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="sm:ml-64 pt-16 sm:pt-0 pb-20 sm:pb-0 px-4 sm:p-4">
        <div class="sticky top-14 sm:top-0 z-30 -mx-4 sm:-mx-5 mb-8 bg-slate-900 px-6 sm:px-8 py-5 sm:py-8 shadow-lg border-b border-slate-800 w-[calc(100%+2rem)] sm:w-[calc(100%+2.5rem)] sm:-mt-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 sm:gap-4">
                <div>
                    <h1 class="text-xl sm:text-3xl font-extrabold text-white tracking-tight">@yield('subtitle')</h1>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1">@yield('caption')</p>
                </div>
                <div>@yield('search')</div>
            </div>
        </div>
        <div class="min-h-screen">
            @yield('content')
        </div>
    </div>

    {{-- Mobile Bottom Navigation --}}
    <nav class="sm:hidden fixed bottom-0 left-0 right-0 z-50 bg-slate-900 border-t border-slate-700 px-2 py-2">
        <div class="flex justify-around items-center">
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center text-slate-400 hover:text-white transition">
                <span class="text-xl">📊</span>
                <span class="text-xs mt-0.5">Home</span>
            </a>
            <a href="{{ route('products.index') }}" class="flex flex-col items-center text-slate-400 hover:text-white transition">
                <span class="text-xl">🤖</span>
                <span class="text-xs mt-0.5">Products</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex flex-col items-center text-slate-400 hover:text-white transition">
                <span class="text-xl">🛒</span>
                <span class="text-xs mt-0.5">Orders</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center text-slate-400 hover:text-white transition">
                <span class="text-xl">👥</span>
                <span class="text-xs mt-0.5">Users</span>
            </a>
            <button onclick="document.getElementById('mobile-menu-admin').classList.toggle('hidden')" class="flex flex-col items-center text-slate-400 hover:text-white transition">
                <span class="text-xl">☰</span>
                <span class="text-xs mt-0.5">More</span>
            </button>
        </div>
    </nav>

    {{-- Mobile More Menu --}}
    <div id="mobile-menu-admin" class="hidden sm:hidden fixed bottom-16 left-0 right-0 z-50 bg-slate-900 border-t border-slate-700 p-4 space-y-2">
        <a href="{{ route('brands.index') }}" class="flex items-center gap-3 px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
            <span>🏷️</span><span class="text-sm">Brands</span>
        </a>
        <a href="{{ route('editions.index') }}" class="flex items-center gap-3 px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
            <span>📦</span><span class="text-sm">Editions</span>
        </a>
        <a href="{{ route('news.index') }}" class="flex items-center gap-3 px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
            <span>📢</span><span class="text-sm">News</span>
        </a>
        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
            <span>📊</span><span class="text-sm">Reports</span>
        </a>
        <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition">
            <span>⚙️</span><span class="text-sm">Profile</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-red-400 rounded-lg hover:bg-slate-800 transition">
                <span>🚪</span><span class="text-sm">Logout</span>
            </button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>