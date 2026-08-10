<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function __construct()
    {
    }

    public function index(Request $request)
    {
        $products = Product::with('category')->where('is_active', true)->get();
        return view('home', compact('products'));
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }
        return view('product-detail', compact('product'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return response()->json(['error' => 'Query tidak boleh kosong'], 400);
        }

        try {
            $query = strip_tags($query);
            $query = substr($query, 0, 500);

            $products = Product::with('category')
                ->where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%')
                        ->orWhere('description', 'like', '%' . $query . '%')
                        ->orWhereHas('category', function ($subQ) use ($query) {
                            $subQ->where('name', 'like', '%' . $query . '%');
                        });
                })
                ->get(['id', 'name', 'description', 'price', 'category_id', 'slug', 'image']);

            $ids = $products->pluck('id')->toArray();

            return response()->json([
                'success' => true,
                'message' => 'Pencarian berhasil',
                'data' => [
                    'total' => count($products),
                    'products' => $products->map(fn($p) => [
                        'id' => $p->id,
                        'name' => $p->name,
                        'slug' => $p->slug,
                        'category' => $p->category->name ?? 'Produk',
                        'description' => substr($p->description, 0, 100),
                        'price' => $p->price,
                        'image' => $p->image
                    ])
                ],
                'ids' => $ids
            ]);

        } catch (\Exception $e) {
            Log::error('Search Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Gagal melakukan pencarian: ' . $e->getMessage()
            ], 500);
        }
    }
}
