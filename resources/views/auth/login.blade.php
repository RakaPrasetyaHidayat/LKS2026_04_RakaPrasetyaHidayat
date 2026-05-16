<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Smart Umkm catalog</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FBF9F6] font-inter text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Left Side: Login Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-16 lg:px-24">
            <div class="w-full max-w-md mx-auto">
                <div class="mb-10">
                    <h1 class="text-3xl font-bold text-slate-900 mb-2">Smart Umkm <span class="text-primary">catalog</span></h1>
                    <p class="text-slate-500 font-medium">Platform Katalog UMKM Modern</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
                    <h2 class="text-xl font-bold text-slate-800 mb-1">Selamat Datang</h2>
                    <p class="text-slate-500 text-sm mb-6">Masuk untuk mengelola katalog Anda</p>

                    @if ($errors->any())
                        <div class="mb-5 p-4 bg-red-50 border border-red-100 text-red-600 rounded-lg text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf
                        <div class="mb-5">
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-3 bg-[#FBF9F6] border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 focus:bg-white text-slate-800 transition-colors @error('email') border-red-500 @enderror" placeholder="admin@example.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-8">
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                            <input type="password" id="password" name="password" required class="w-full px-4 py-3 bg-[#FBF9F6] border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 focus:bg-white text-slate-800 transition-colors @error('password') border-red-500 @enderror" placeholder="••••••••">
                            @error('password')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-[#1e3a8a] text-white py-3.5 rounded-xl hover:bg-[#172554] transition-colors font-semibold shadow-sm mb-5">
                            Masuk
                        </button>

                        <div class="text-center">
                            <span class="inline-block px-3 py-1 bg-slate-100/50 text-slate-500 rounded-md text-xs font-medium border border-slate-100">Demo: admin@example.com / password</span>
                        </div>
                    </form>
                </div>
                
                    Smart Umkm catalog &copy; 2026
                </p>
            </div>
        </div>

        <!-- Right Side: Imagery (Hidden on Mobile) -->
        <div class="hidden lg:flex lg:w-1/2 bg-[#eff6ff] flex-col items-center justify-center p-12 overflow-hidden relative">
            <div class="absolute inset-0 bg-[#dbeafe] opacity-30 pattern-diagonal-lines"></div>
            
            <div class="relative z-10 w-full max-w-lg mb-8">
                <h2 class="text-2xl font-bold text-[#1e3a8a] mb-2 text-center">Produk Unggulan UMKM</h2>
                <p class="text-blue-800/70 text-center mb-8">Platform manajemen untuk beragam produk unggulan lokal</p>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-2 rounded-2xl shadow-sm border border-blue-50 transform hover:-translate-y-1 transition-transform">
                        <!-- Asset 1: Kue Pink -->
                        <div class="aspect-square rounded-xl bg-[#f8fafc] overflow-hidden">
                            <img src="{{ asset('images/assets/kue.jpg') }}" alt="Kue Tradisional" class="w-full h-full object-cover text-xs text-slate-400 flex items-center justify-center" onerror="this.outerHTML='<div class=\'w-full h-full flex flex-col items-center justify-center bg-slate-100 text-slate-400 text-sm\'><span class=\'font-medium mx-4 text-center\'>Isi dengan kue.jpg dari chat</span></div>'">
                        </div>
                    </div>
                    <div class="bg-white p-2 rounded-2xl shadow-sm border border-blue-50 transform translate-y-6 hover:translate-y-4 transition-transform">
                        <!-- Asset 2: Kecap -->
                        <div class="aspect-square rounded-xl bg-[#f8fafc] overflow-hidden">
                            <img src="{{ asset('images/assets/kecap.jpg') }}" alt="Produk UMKM" class="w-full h-full object-cover text-xs text-slate-400 flex items-center justify-center" onerror="this.outerHTML='<div class=\'w-full h-full flex flex-col items-center justify-center bg-slate-100 text-slate-400 text-sm\'><span class=\'font-medium mx-4 text-center\'>Isi dengan kecap.jpg dari chat</span></div>'">
                        </div>
                    </div>
                    <div class="bg-white p-2 rounded-2xl shadow-sm border border-blue-50 col-span-2 mt-4 transform hover:-translate-y-1 transition-transform">
                        <!-- Asset 3: Simeut -->
                        <div class="h-40 rounded-xl bg-[#f8fafc] overflow-hidden flex">
                            <img src="{{ asset('images/assets/simeut.jpg') }}" alt="Goreng Simeut" class="w-full h-full object-cover text-xs text-slate-400 flex items-center justify-center" onerror="this.outerHTML='<div class=\'w-full h-full flex flex-col items-center justify-center bg-slate-100 text-slate-400 text-sm\'><span class=\'font-medium mx-4 text-center\'>Isi dengan simeut.jpg dari chat</span></div>'">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
