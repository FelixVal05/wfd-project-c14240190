<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title')</title>
</head>
<body class="bg-slate-50">
    <button data-drawer-target="sidebar-multi-level-sidebar" data-drawer-toggle="sidebar-multi-level-sidebar" aria-controls="sidebar-multi-level-sidebar" type="button" class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
        <span class="sr-only">Open sidebar</span>
        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10"/>
        </svg>
    </button>

    <aside id="sidebar-multi-level-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
        <div class="fixed inset-0 z-30 bg-black bg-opacity-50 hidden sm:hidden" id="sidebar-overlay" onclick="closeSidebar()"></div>
        <div class="h-full px-3 py-4 overflow-y-auto bg-slate-900 flex flex-col justify-between">
            <div>
                <a href="/" class="flex items-center ps-2.5 mb-6">
                    <img src="{{ Vite::asset('resources/assets/blokees_logo.jpeg') }}" class="h-10 me-2 rounded-lg shadow-sm" alt="blokees-logo">
                    <span class="self-center text-2xl font-bold text-white whitespace-nowrap tracking-tight">Blokees</span>
                </a>

                <p class="text-xs text-slate-500 uppercase font-bold tracking-widest px-2 mb-2">Main Menu</p>
                <ul class="space-y-1 font-medium">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition group">
                            <span>📊 Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.about') }}" class="flex items-center px-3 py-2 text-white rounded-lg hover:bg-slate-800 transition group">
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

            {{-- Bottom --}}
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

    <div class="p-4 sm:ml-64">
        <div class="sticky top-0 z-50 -mt-5 -mx-5 mb-8 bg-slate-900 px-8 py-8 shadow-lg border-b border-slate-800 w-[calc(100%+2.5rem)]">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">@yield('subtitle')</h1>
                    <p class="text-slate-400 text-sm mt-1">@yield('caption')</p>
                </div>
                <div>@yield('search')</div>
            </div>
        </div>
        <div class="min-h-screen">
            @yield('content')
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>
<style>
    ::-webkit-scrollbar { display: none; }
    * { scrollbar-width: none; }
</style>

<script>
    function closeSidebar() {
        document.getElementById('seller-sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.add('hidden');
    }
    document.querySelector('[data-drawer-toggle="seller-sidebar"]').addEventListener('click', function() {
        document.getElementById('sidebar-overlay').classList.toggle('hidden');
    });
</script>