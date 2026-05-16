@extends('layouts.app')

@section('title', 'Tambah Produk - Smart UMKM Catalog')
@section('page-title', 'Tambah Produk')
@section('page-subtitle', 'Buat produk katalog baru dengan asistensi AI modern')

@section('content')
<div class="max-w-2xl mx-auto" x-data="aiProductForm()">

    {{-- AI Assistant View Modal --}}
    <div x-show="modal.open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" @keydown.escape.window="modal.open = false" style="display:none">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg max-h-[85vh] flex flex-col" @click.stop>
            <div class="flex items-center justify-between px-8 py-5 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-900" x-text="modal.title"></h3>
                <button @click="modal.open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-8 py-6 overflow-y-auto flex-1">
                <template x-if="modal.type === 'description'">
                    <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-line font-medium" x-text="modal.content"></p>
                </template>
                <template x-if="modal.type === 'seo'">
                    <div class="space-y-5">
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">SEO Title</p>
                            <p class="text-slate-900 font-bold" x-text="modal.data.seo_title"></p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Meta Description</p>
                            <p class="text-slate-700 text-sm font-medium" x-text="modal.data.meta_description"></p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Keywords</p>
                            <p class="text-slate-700 text-sm font-medium" x-text="modal.data.keywords"></p>
                        </div>
                    </div>
                </template>
                <template x-if="modal.type === 'caption'">
                    <div class="space-y-5">
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-1">Instagram</p>
                            <p class="text-slate-700 text-sm font-medium whitespace-pre-line" x-text="modal.data.instagram"></p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs font-bold text-green-600 uppercase tracking-widest mb-1">WhatsApp</p>
                            <p class="text-slate-700 text-sm font-medium whitespace-pre-line" x-text="modal.data.whatsapp"></p>
                        </div>
                    </div>
                </template>
            </div>
            <div class="px-8 py-5 border-t border-slate-100 flex items-center gap-3">
                <button @click="applyResult()" class="bg-[#1e3a8a] text-white px-6 py-3 rounded-2xl hover:bg-blue-900 transition-all text-sm font-bold shadow-lg shadow-blue-900/10" x-show="modal.type === 'description'">Gunakan Sekarang</button>
                <button @click="copyToClipboard(modal.content || JSON.stringify(modal.data))" class="bg-slate-100 text-slate-700 px-6 py-3 rounded-2xl hover:bg-slate-200 transition-all text-sm font-bold flex items-center gap-2">
                    <span x-text="copied ? 'Tersalin!' : 'Salin Data'"></span>
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 p-10">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-8">
                <label for="category_id" class="block text-sm font-bold text-slate-700 mb-3">Pilih Kategori</label>
                <select id="category_id" name="category_id" x-model="form.category" required class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#1e3a8a] focus:bg-white transition-all font-medium">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" data-name="{{ $category->name }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-8">
                <label for="name" class="block text-sm font-bold text-slate-700 mb-3">Nama Produk</label>
                <input type="text" id="name" name="name" x-model="form.name" required placeholder="Contoh: Keripik Pisang Madu" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#1e3a8a] focus:bg-white transition-all font-medium">
            </div>

            <div class="mb-8">
                <label for="slug" class="block text-sm font-bold text-slate-700 mb-3">URL Slug</label>
                <input type="text" id="slug" name="slug" required placeholder="keripik-pisang-madu" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#1e3a8a] focus:bg-white transition-all font-medium">
            </div>

            <div class="mb-8">
                <div class="flex items-center justify-between mb-3">
                    <label for="description" class="block text-sm font-bold text-slate-700">Deskripsi Lengkap</label>
                    <button type="button" @click="generateDescription()" :disabled="loading.description" class="text-xs font-bold bg-blue-50 text-[#1e3a8a] px-4 py-2 rounded-xl hover:bg-blue-100 transition-all flex items-center gap-2">
                        <span x-text="loading.description ? 'Membuat...' : '✨ Generate Deskripsi AI'"></span>
                    </button>
                </div>
                <textarea id="description" name="description" rows="5" x-model="form.description" required class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#1e3a8a] focus:bg-white transition-all font-medium"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="price" class="block text-sm font-bold text-slate-700 mb-3">Harga (Rp)</label>
                    <input type="number" id="price" name="price" x-model="form.price" required class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#1e3a8a] focus:bg-white transition-all font-medium" placeholder="0">
                </div>
                <div>
                    <label for="stock" class="block text-sm font-bold text-slate-700 mb-3">Stok</label>
                    <input type="number" id="stock" name="stock" required class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#1e3a8a] focus:bg-white transition-all font-medium" placeholder="0">
                </div>
            </div>

            <div class="mb-10 p-6 bg-slate-50 rounded-[1.5rem] border border-slate-200">
                <p class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Integrasi Asisten AI</p>
                <div class="flex flex-wrap gap-3">
                    <button type="button" @click="generateSeo()" :disabled="loading.seo" class="bg-white text-slate-700 px-4 py-2.5 rounded-xl border border-slate-200 hover:border-[#1e3a8a] hover:text-[#1e3a8a] transition-all text-sm font-bold flex items-center gap-2">
                        🔍 Buat SEO
                    </button>
                    <button type="button" @click="generateCaption()" :disabled="loading.caption" class="bg-white text-slate-700 px-4 py-2.5 rounded-xl border border-slate-200 hover:border-[#1e3a8a] hover:text-[#1e3a8a] transition-all text-sm font-bold flex items-center gap-2">
                        📣 Buat Caption
                    </button>
                    <button type="button" @click="recommendCategory()" :disabled="loading.category" class="bg-white text-slate-700 px-4 py-2.5 rounded-xl border border-slate-200 hover:border-[#1e3a8a] hover:text-[#1e3a8a] transition-all text-sm font-bold flex items-center gap-2">
                        🏷️ Rekomendasi Kategori
                    </button>
                </div>
                <p x-show="aiError" x-text="aiError" class="mt-4 text-xs text-red-600 font-bold" style="display:none"></p>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-700 mb-4">Gambar Produk</label>
                <div class="border-2 border-dashed border-slate-200 rounded-[2rem] p-10 text-center hover:border-[#1e3a8a] hover:bg-blue-50/30 transition-all cursor-pointer group" onclick="document.getElementById('image').click()">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-white transition-all">
                        <svg class="w-8 h-8 text-slate-400 group-hover:text-[#1e3a8a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <p class="text-slate-500 font-bold">Klik untuk mengunggah foto produk</p>
                    <input type="file" id="image" name="image" required class="hidden">
                    <div id="imagePreview" class="mt-5"></div>
                </div>
            </div>

            <div class="mb-10 flex items-center p-5 bg-slate-50 rounded-2xl border border-slate-100">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-6 h-6 text-[#1e3a8a] rounded-lg border-slate-300 focus:ring-[#1e3a8a]">
                <label for="is_active" class="ml-4 text-sm font-bold text-slate-700">Tampilkan produk langsung di katalog</label>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="flex-1 bg-[#1e3a8a] text-white px-8 py-5 rounded-[1.5rem] hover:bg-blue-900 transition-all font-black shadow-xl shadow-blue-900/20">Simpan Produk Baru</button>
                <a href="{{ route('admin.products.index') }}" class="px-8 py-5 rounded-[1.5rem] bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition-all">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function aiProductForm() {
    return {
        form: { name: '', category: '', description: '', price: '' },
        loading: { description: false, seo: false, caption: false, category: false },
        aiError: '', copied: false,
        modal: { open: false, title: '', type: '', content: '', data: {} },
        getCategoryName() {
            const sel = document.getElementById('category_id');
            const opt = sel.options[sel.selectedIndex];
            return opt ? (opt.dataset.name || opt.text) : '';
        },
        async aiRequest(endpoint, payload) {
            this.aiError = '';
            const res = await fetch(`/api/ai/${endpoint}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!json.success) throw new Error(json.message);
            return json.data;
        },
        async generateDescription() {
            if (!this.form.name) { this.aiError = 'Nama produk wajib diisi.'; return; }
            this.loading.description = true;
            try {
                const data = await this.aiRequest('generate-description', { product_name: this.form.name, category: this.getCategoryName() });
                this.modal = { open: true, title: 'Optimasi Deskripsi', type: 'description', content: data.description, data: {} };
            } catch (e) { this.aiError = e.message; } finally { this.loading.description = false; }
        },
        async generateSeo() {
            if (!this.form.name) { this.aiError = 'Nama produk wajib diisi.'; return; }
            this.loading.seo = true;
            try {
                const data = await this.aiRequest('generate-seo', { product_name: this.form.name, category: this.getCategoryName(), description: this.form.description });
                this.modal = { open: true, title: 'Metadata SEO', type: 'seo', content: '', data };
            } catch (e) { this.aiError = e.message; } finally { this.loading.seo = false; }
        },
        async generateCaption() {
            if (!this.form.name) { this.aiError = 'Nama produk wajib diisi.'; return; }
            this.loading.caption = true;
            try {
                const data = await this.aiRequest('generate-caption', { product_name: this.form.name, category: this.getCategoryName(), price: this.form.price, description: this.form.description });
                this.modal = { open: true, title: 'Caption Promosi', type: 'caption', content: '', data };
            } catch (e) { this.aiError = e.message; } finally { this.loading.caption = false; }
        },
        async recommendCategory() {
            if (!this.form.name) { this.aiError = 'Nama produk wajib diisi.'; return; }
            this.loading.category = true;
            try {
                const data = await this.aiRequest('recommend-category', { product_name: this.form.name });
                this.modal = { open: true, title: 'Rekomendasi Kategori', type: 'seo', content: '', data: { seo_title: data.recommended_category, meta_description: data.reason, keywords: data.alternatives.join(', ') } };
            } catch (e) { this.aiError = e.message; } finally { this.loading.category = false; }
        },
        applyResult() { this.form.description = this.modal.content; this.modal.open = false; },
        async copyToClipboard(text) { await navigator.clipboard.writeText(text); this.copied = true; setTimeout(() => this.copied = false, 2000); }
    }
}

document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    if (file) {
        const r = new FileReader();
        r.onload = (e) => {
            preview.innerHTML = `<img src="${e.target.result}" class="w-48 h-48 object-cover rounded-[2rem] mx-auto shadow-md border-4 border-white">`;
        };
        r.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection
