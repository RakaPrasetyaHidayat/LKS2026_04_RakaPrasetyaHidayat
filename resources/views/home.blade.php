<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Produk - Smart Umkm catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .text-primary { color: #1e3a8a; }
        .bg-primary { background-color: #1e3a8a; }
        .hover-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px -8px rgba(30, 58, 138, 0.15); }
    </style>
</head>
<body class="text-slate-800 antialiased">
    <nav class="bg-white border-b border-slate-100 py-5 px-6 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center">
                <span class="text-xl font-bold tracking-tight text-slate-900">Smart Umkm <span class="text-primary">catalog</span></span>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-sm font-semibold text-primary">Beranda</a>
                <a href="#katalog" class="text-sm font-semibold text-slate-500 hover:text-primary transition-colors">Katalog</a>
                
            </div>
        </div>
    </nav>

    <header class="pt-20 pb-24 px-6 bg-white border-b border-slate-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-96 h-96 bg-blue-50 rounded-full blur-3xl opacity-50"></div>
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 mb-6 leading-tight">Eksplorasi Produk <br/><span class="text-primary">Smart Umkm catalog</span></h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-12 leading-relaxed">Platform katalog digital terpadu untuk menemukan produk lokal unggulan hasil karya pelaku usaha terpilih.</p>
            
            <div class="max-w-xl mx-auto relative group">
                <form id="search-form" onsubmit="handleSearch(event)" class="bg-white p-2 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center transition-all group-focus-within:ring-2 group-focus-within:ring-primary group-focus-within:border-primary">
                    <input type="text" id="search-query" placeholder="Cari produk: 'Keripik', 'Tas', 'Kerajinan'..." class="flex-1 px-5 py-3 focus:outline-none text-slate-700 font-medium placeholder-slate-400 bg-transparent" required>
                    <button type="submit" class="bg-primary text-white px-8 py-3.5 rounded-xl hover:bg-blue-900 transition-all font-bold">
                        <span>Cari</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-16 px-6">
        <div class="flex flex-col md:flex-row gap-4 justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-2" id="katalog">Semua Katalog</h2>
                <p class="text-slate-500 font-medium">Menampilkan produk UMKM terkurasi</p>
            </div>
            <div id="filter-status" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-full text-sm font-bold hidden border border-slate-200"></div>
        </div>

        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">
            <div class="col-span-full py-32 text-center" id="loading-state">
                <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 border-slate-200 border-t-primary mb-4"></div>
                <p class="text-slate-400 font-semibold">Menyiapkan katalog terbaik untuk Anda...</p>
            </div>
        </div>
    </main>

    <footer class="bg-slate-900 text-slate-400 py-20 mt-20">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>&copy; 2026 Smart Umkm catalog. Memberdayakan UMKM Lokal.</p>
        </div>
    </footer>

    <script>
        async function handleSearch(event) {
            event.preventDefault();
            const query = document.getElementById('search-query').value;
            if (!query.trim()) return;

            document.getElementById('filter-status').classList.add('hidden');
            document.getElementById('product-grid').innerHTML = '<div class="col-span-full py-20 text-center"><div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-slate-200 border-t-primary"></div></div>';

            try {
                const response = await fetch('/search', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ query })
                });

                const data = await response.json();
                if (!data.success) throw new Error(data.error || 'Pencarian gagal');

                renderProducts(data.data.products);
                const statusDiv = document.getElementById('filter-status');
                statusDiv.innerText = `Ditemukan ${data.data.total} hasil`;
                statusDiv.classList.remove('hidden');
                document.getElementById('search-query').scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (error) {
                document.getElementById('product-grid').innerHTML = `<div class="col-span-full text-center py-20"><p class="text-red-500 font-semibold">${error.message}</p></div>`;
            }
        }

        async function fetchProducts() {
            try {
                const response = await fetch('/api/products?limit=24');
                const json = await response.json();
                if (!json.success) throw new Error('Gagal memuat produk');
                renderProducts(json.data);
            } catch (error) {
                document.getElementById('product-grid').innerHTML = '<div class="col-span-full text-center py-20 text-red-500 font-bold">Terjadi kesalahan. Silahkan refresh halaman.</div>';
            }
        }

        function renderProducts(products) {
            const grid = document.getElementById('product-grid');
            if (!products || products.length === 0) {
                grid.innerHTML = '<div class="col-span-full py-20 text-center"><p class="text-slate-400 font-semibold italic text-xl">Tidak ada produk ditemukan.</p></div>';
                return;
            }
            grid.innerHTML = '';
            products.forEach(product => {
                const imageUrl = product.image ? product.image : null;
                const imageHtml = imageUrl 
                    ? `<img src="${imageUrl}" alt="${escapeHtml(product.name)}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">`
                    : `<div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300"><svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>`;

                const price = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(product.price);
                const detailUrl = `/product/${product.slug}`;
                const categoryName = product.category ? escapeHtml(product.category.name) : 'Produk';

                const card = `
                <a href="${detailUrl}" class="product-card group hover-card bg-white rounded-[2.5rem] p-4 border border-slate-100 transition-all duration-300">
                    <div class="aspect-[4/5] rounded-[1.8rem] bg-slate-50 relative overflow-hidden mb-6 shadow-sm border border-slate-50">
                        ${imageHtml}
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/95 backdrop-blur shadow-sm text-primary px-4 py-1.5 rounded-full text-xs font-bold">${categoryName}</span>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <h3 class="font-bold text-slate-900 text-lg mb-2 group-hover:text-primary transition-colors line-clamp-2">${escapeHtml(product.name)}</h3>
                        <div class="flex items-center justify-between mt-auto">
                            <span class="text-primary font-extrabold text-lg">${price}</span>
                            <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-primary group-hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </div>
                    </div>
                </a>`;
                grid.innerHTML += card;
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        document.addEventListener('DOMContentLoaded', fetchProducts);
    </script>
</body>
</html>
