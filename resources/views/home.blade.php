<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Produk - Smart Umkm catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                <a href="{{ route('login') }}" class="text-sm font-bold bg-primary text-white px-6 py-2.5 rounded-full hover:bg-blue-900 transition-all shadow-lg shadow-blue-900/10">Admin</a>
            </div>
        </div>
    </nav>

    <header class="pt-20 pb-24 px-6 bg-white border-b border-slate-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-96 h-96 bg-blue-50 rounded-full blur-3xl opacity-50"></div>
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 mb-6 leading-tight">Eksplorasi Produk <br/><span class="text-primary">Smart Umkm catalog</span></h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-12 leading-relaxed">Platform katalog digital terpadu untuk menemukan produk lokal unggulan hasil karya pelaku usaha terpilih.</p>
            
            <div class="max-w-xl mx-auto relative group">
                <div class="bg-white p-2 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center transition-all group-focus-within:ring-2 group-focus-within:ring-primary group-focus-within:border-primary">
                    <input type="text" id="ai-query" placeholder="Tanya AI: 'Cari keripik yang renyah dan harganya murah...'" class="flex-1 px-5 py-3 focus:outline-none text-slate-700 font-medium placeholder-slate-400 bg-transparent">
                    <button onclick="askAI()" class="bg-primary text-white px-8 py-3.5 rounded-xl hover:bg-blue-900 transition-all font-bold">
                        <span>Tanya AI</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-16 px-6">
        <section id="ai-result-section" class="hidden mb-16 animate-in fade-in slide-in-from-top-4 duration-500">
            <div class="bg-blue-50/50 backdrop-blur-sm border border-blue-100 rounded-[2rem] p-10 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                </div>
                <div class="flex items-start space-x-6 relative z-10">
                    <div class="bg-primary p-3 rounded-2xl text-white shadow-lg shadow-blue-900/20 font-bold">
                        AI
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-primary mb-3">Analisis Kecerdasan Buatan</h3>
                        <div id="ai-response-text" class="text-slate-600 leading-relaxed font-medium">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="flex flex-col md:flex-row gap-4 justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-2">Semua Katalog</h2>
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

    <!-- Floating AI Chatbot -->
    <div x-data="aiChatbot()" class="fixed bottom-8 right-8 z-[60]">
        <button @click="open = !open" 
            class="bg-primary text-white p-4 rounded-2xl shadow-2xl hover:bg-blue-900 transition-all duration-300 group flex items-center space-x-2">
            <span class="font-bold text-sm" x-text="open ? 'Tutup' : 'Tanya AI'"></span>
        </button>

        <div x-show="open" x-transition class="absolute bottom-20 right-0 w-[350px] md:w-[400px] bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[500px]" style="display:none">
            <div class="bg-primary p-5 text-white flex items-center">
                <span class="font-bold">Asisten Virtual UMKM</span>
            </div>
            <div class="flex-1 p-5 overflow-y-auto space-y-4 bg-slate-50 min-h-[300px]" id="chat-messages">
                <div class="flex items-start">
                    <div class="bg-white text-slate-700 px-4 py-2 rounded-2xl rounded-tl-none text-sm shadow-sm border border-slate-100">
                        Halo! Ada yang bisa saya bantu?
                    </div>
                </div>
            </div>
            <div class="p-4 border-t border-slate-100 flex items-center space-x-2">
                <input type="text" x-model="userInput" @keydown.enter="sendMessage()" placeholder="Tanyakan sesuatu..." class="flex-1 px-4 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                <button @click="sendMessage()" class="bg-primary text-white p-2 rounded-xl hover:bg-blue-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <footer class="bg-slate-900 text-slate-400 py-20 mt-20">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>&copy; 2026 Smart Umkm catalog. Memberdayakan UMKM Lokal.</p>
        </div>
    </footer>

    <script>
        function aiChatbot() {
            return {
                open: false,
                userInput: '',
                loading: false,
                sendMessage() {
                    const msg = this.userInput.trim();
                    if (!msg || this.loading) return;
                    this.userInput = '';
                    this.appendMessage(msg, 'user');
                    this.loading = true;
                    fetch('/api/ai/chat', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ message: msg })
                    })
                    .then(r => r.json())
                    .then(d => this.appendMessage(d.data.reply, 'ai'))
                    .finally(() => this.loading = false);
                },
                appendMessage(text, type) {
                    const c = document.getElementById('chat-messages');
                    const d = document.createElement('div');
                    d.className = type === 'user' ? 'flex justify-end' : 'flex justify-start';
                    d.innerHTML = `<div class="${type==='user'?'bg-primary text-white':'bg-white text-slate-700 shadow-sm border border-slate-100'} px-4 py-2 rounded-2xl ${type==='user'?'rounded-tr-none':'rounded-tl-none'} text-sm max-w-[85%]">${text}</div>`;
                    c.appendChild(d);
                    c.scrollTop = c.scrollHeight;
                }
            }
        }

        async function fetchProducts() {
            try {
                const res = await fetch('/api/products?limit=24');
                const json = await res.json();
                renderProducts(json.data);
            } catch (err) {
                document.getElementById('product-grid').innerHTML = '<div class="col-span-full text-center py-20 text-red-500 font-bold">Terjadi gangguan teknis.</div>';
            }
        }

        function renderProducts(products) {
            const grid = document.getElementById('product-grid');
            if (!products || products.length === 0) {
                grid.innerHTML = '<div class="col-span-full py-20 text-center"><p class="text-slate-400 font-semibold italic text-xl">Belum ada produk.</p></div>';
                return;
            }
            grid.innerHTML = '';
            products.forEach(product => {
                const imageUrl = product.image;
                const imageHtml = imageUrl 
                    ? `<img src="${imageUrl}" alt="${escapeHtml(product.name)}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">`
                    : `<div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300"><svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>`;

                const price = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(product.price);
                const detailUrl = `/product/${product.slug}`;

                const card = `
                <a href="${detailUrl}" class="product-card group hover-card bg-white rounded-[2.5rem] p-4 border border-slate-100 transition-all duration-300" data-id="${product.id}">
                    <div class="aspect-[4/5] rounded-[1.8rem] bg-slate-50 relative overflow-hidden mb-6 shadow-sm border border-slate-50">
                        ${imageHtml}
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/95 backdrop-blur shadow-sm text-primary px-4 py-1.5 rounded-full text-xs font-bold">${escapeHtml(product.category ? product.category.name : 'Produk')}</span>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <h3 class="font-bold text-slate-900 text-lg mb-2 group-hover:text-primary transition-colors line-clamp-1">${escapeHtml(product.name)}</h3>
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
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function askAI() {
            const query = document.getElementById('ai-query').value;
            if (!query) return;

            const btn = document.querySelector('button[onclick="askAI()"]');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Menganalisis...</span>';
            btn.disabled = true;

            try {
                const response = await fetch('/ai-search', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ query })
                });

                const data = await response.json();
                if (data.error) throw new Error(data.error);

                const section = document.getElementById('ai-result-section');
                section.classList.remove('hidden');
                document.getElementById('ai-response-text').innerText = data.response;

                const productCards = document.querySelectorAll('.product-card');
                const filterStatus = document.getElementById('filter-status');
                
                if (data.ids && data.ids.length > 0) {
                    productCards.forEach(card => {
                        const id = card.getAttribute('data-id');
                        if (data.ids.map(String).includes(String(id))) {
                            card.classList.remove('opacity-30', 'grayscale', 'scale-95');
                            card.classList.add('ring-2', 'ring-primary/20', 'border-primary/20');
                        } else {
                            card.classList.add('opacity-30', 'grayscale', 'scale-95');
                            card.classList.remove('ring-2', 'ring-primary/20');
                        }
                    });
                    filterStatus.innerText = `AI merekomendasikan ${data.ids.length} hasil terpilih`;
                    filterStatus.classList.remove('hidden');
                } else {
                    productCards.forEach(card => card.classList.remove('opacity-30', 'grayscale', 'scale-95', 'ring-2', 'ring-primary/20'));
                    filterStatus.classList.add('hidden');
                }
                section.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (err) {
                alert('Informasi: ' + err.message);
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
        document.addEventListener('DOMContentLoaded', fetchProducts);
    </script>
</body>
</html>
