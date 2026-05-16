<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Smart Umkm catalog')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FBF9F6] min-h-screen font-inter text-slate-800 antialiased overflow-hidden">
    <div class="flex h-screen p-4 gap-4">
        <!-- Sidebar -->
        <aside class="w-72 bg-white rounded-3xl flex flex-col h-full overflow-hidden shrink-0 shadow-sm border border-slate-100 relative z-20">
            <div class="p-8 border-b border-slate-100">
                <h1 class="text-3xl font-extrabold text-[#1e3a8a] tracking-tight whitespace-nowrap">Smart Umkm <span class="text-slate-800">catalog</span></h1>
            </div>

            <nav class="p-5 flex-1 overflow-y-auto space-y-2.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#1e3a8a] text-white' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-800' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-4m0 0l4 4m-4-4v4"></path>
                    </svg>
                    <span class="font-semibold text-sm">Dashboard</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#1e3a8a] text-white' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-800' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    <span class="font-semibold text-sm">Kategori</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-[#1e3a8a] text-white' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-800' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10"></path>
                    </svg>
                    <span class="font-semibold text-sm">Produk</span>
                </a>

                <a href="{{ route('admin.products.trash') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-colors hover:shadow-sm text-slate-600 hover:bg-red-50 hover:text-red-600">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    <span class="font-semibold text-sm">Trash</span>
                </a>
            </nav>

            <div class="p-5 border-t border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-between px-4 py-3.5 rounded-2xl transition-colors bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-800 font-semibold text-sm border border-slate-200">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-full bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <!-- Top Navbar -->
            <nav class="bg-white/80 backdrop-blur-sm px-10 py-5 flex items-center justify-between border-b border-slate-50">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm font-medium text-slate-500 mt-1">@yield('page-subtitle', '')</p>
                </div>
                <div class="flex items-center space-x-5">
                    <div class="flex items-center space-x-4 bg-slate-50 px-5 py-2.5 rounded-2xl border border-slate-100">
                        <div class="w-10 h-10 rounded-full bg-[#1e3a8a] flex items-center justify-center text-white font-bold shadow-sm">
                            {{ substr(auth('admin')->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-bold text-slate-800">{{ auth('admin')->user()->name ?? 'Admin' }}</p>
                            <p class="text-xs font-semibold text-slate-500">{{ auth('admin')->user()->email ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto p-10 scroll-smooth bg-[#FBF9F6]/50">
                @if ($errors->any())
                    <div class="mb-6 p-5 bg-red-50 border border-red-100 text-red-700 rounded-2xl">
                        <p class="font-bold mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Terjadi kesalahan:
                        </p>
                        <ul class="list-disc list-inside space-y-1 font-medium text-sm ml-7">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-6 p-5 bg-blue-50 border border-blue-100 text-[#1e3a8a] rounded-2xl font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-5 bg-red-50 border border-red-100 text-red-700 rounded-2xl font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
