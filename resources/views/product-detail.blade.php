<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} - Smart Umkm catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF9F6; }
        .text-primary { color: #1e3a8a; }
        .bg-primary { background-color: #1e3a8a; }
    </style>
</head>
<body class="text-slate-800 antialiased">
    <nav class="bg-white border-b border-slate-100 py-5 px-6 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="flex items-center">
                <span class="text-xl font-bold tracking-tight text-slate-900">Smart Umkm <span class="text-primary">catalog</span></span>
            </a>
            <a href="/" class="flex items-center space-x-2 text-sm font-bold text-slate-500 hover:text-primary transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                <span>Kembali ke Katalog</span>
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto py-12 px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <div class="space-y-6">
                <div class="aspect-square bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden flex items-center justify-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-2xl">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300 rounded-2xl">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </div>
                <div class="bg-primary/5 rounded-3xl p-6 border border-primary/10 flex items-center space-x-4">
                    <div class="w-12 h-12 bg-primary text-white rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20 font-bold">
                        OK
                    </div>
                    <div>
                        <p class="text-sm font-bold text-primary">Produk Terverifikasi</p>
                        <p class="text-xs text-slate-500 font-medium">Berasal langsung dari UMKM pilihan dan terpercaya.</p>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="inline-block bg-primary text-white px-4 py-1.5 rounded-full text-xs font-bold mb-6 tracking-wide uppercase">
                    {{ $product->category->name }}
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4 leading-tight">{{ $product->name }}</h1>
                <div class="flex items-center space-x-2 text-slate-400 mb-8 font-medium">
                    <span>Lokal Indonesia</span>
                </div>

                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm mb-10">
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-2">Harga</p>
                    <div class="text-4xl font-black text-primary">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                </div>

                <div class="prose prose-slate max-w-none mb-10">
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Informasi Produk</h3>
                    <p class="text-slate-600 leading-relaxed font-medium whitespace-pre-line">
                        {{ $product->description }}
                    </p>
                </div>

                <div class="border-t border-slate-200 pt-10">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="askAIAbout()" class="flex-1 bg-primary text-white px-8 py-5 rounded-[1.5rem] font-bold hover:bg-blue-900 transition-all shadow-xl shadow-primary/20 flex items-center justify-center">
                            <span>Tanya AI tentang Produk Ini</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <section id="ai-chat-section" class="hidden mt-20 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="bg-white rounded-[3rem] p-10 border border-slate-100 shadow-xl">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-12 h-12 bg-primary text-white rounded-2xl flex items-center justify-center font-bold">
                        AI
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-slate-900">Analisis Mendalam AI</h2>
                        <p class="text-sm font-semibold text-slate-400">Diskusi cerdas mengenai keunggulan produk</p>
                    </div>
                </div>
                <div id="ai-response" class="text-slate-600 leading-relaxed font-medium bg-slate-50 p-8 rounded-[2rem] border border-slate-50">
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-900 text-slate-500 py-16 mt-20">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p class="text-sm font-bold tracking-widest uppercase mb-4 text-slate-700">Katalog UMKM Terintegrasi</p>
            <p class="text-slate-500 font-medium">&copy; 2026 Smart Umkm catalog digital portal. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        async function askAIAbout() {
            const btn = document.querySelector('button[onclick="askAIAbout()"]');
            btn.innerHTML = '<span>Sedangkan Menganalisis...</span>';
            btn.disabled = true;

            try {
                const response = await fetch('/ai-search', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ query: 'Beri saya ulasan positif dan keunggulan dari produk ' + '{{ $product->name }}' + ' yang dikategorikan sebagai ' + '{{ $product->category->name }}' })
                });

                const data = await response.json();
                document.getElementById('ai-chat-section').classList.remove('hidden');
                document.getElementById('ai-response').innerText = data.response;
                document.getElementById('ai-chat-section').scrollIntoView({ behavior: 'smooth', block: 'end' });
            } catch (err) {
                alert('Informasi: Layanan sedang sibuk.');
            } finally {
                btn.innerHTML = '<span>Tanya AI tentang Produk Ini</span>';
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>
