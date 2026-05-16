<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(protected ProductService $service)
    {
    }

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(10);
        $categories = Category::all();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', [
            'categories' => $categories,
        ]);
    }

    public function store(ProductRequest $request)
    {
        try {
            $this->service->createProduct($request->validated());
            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil dibuat');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal membuat produk: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        try {
            $this->service->updateProduct($product->id, $request->validated());
            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        try {
            $this->service->deleteProduct($product->id);
            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    public function trash()
    {
        $trashedProducts = Product::onlyTrashed()->paginate(10);

        return view('admin.products.trash', [
            'products' => $trashedProducts,
        ]);
    }

    public function restore($id)
    {
        try {
            $product = Product::onlyTrashed()->find($id);
            
            if (!$product) {
                return redirect()->back()->with('error', 'Produk tidak ditemukan');
            }

            $this->service->restoreProduct($id);
            return redirect()->route('admin.products.trash')
                ->with('success', 'Produk berhasil dipulihkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memulihkan produk: ' . $e->getMessage());
        }
    }

    public function forceDelete($id)
    {
        try {
            $product = Product::onlyTrashed()->find($id);
            
            if (!$product) {
                return redirect()->back()->with('error', 'Produk tidak ditemukan');
            }

            $this->service->forceDeleteProduct($id);
            return redirect()->route('admin.products.trash')
                ->with('success', 'Produk berhasil dihapus permanen');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }
}
