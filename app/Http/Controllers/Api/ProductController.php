<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(protected ProductService $service)
    {
    }

    public function index(Request $request)
    {
        try {
            $search = $request->query('search');
            $category = $request->query('category');
            $sort = $request->query('sort', 'latest');
            $limit = $request->query('limit', 15);
            $active = $request->query('active', 1);

            if ($search) {
                $products = $this->service->searchProducts($search);
            } elseif ($category) {
                $products = $this->service->filterByCategory($category, $limit);
            } elseif ($sort) {
                $products = $this->service->sortProducts($sort, $limit);
            } else {
                $products = $this->service->getActiveWithPagination($limit);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data produk berhasil diambil',
                'data' => ProductResource::collection($products->items()),
                'meta' => [
                    'total' => $products->total(),
                    'per_page' => $products->perPage(),
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'from' => $products->firstItem(),
                    'to' => $products->lastItem(),
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $product = $this->service->getProductById($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data produk berhasil diambil',
                'data' => new ProductResource($product->load('category'))
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function showBySlug($slug)
    {
        try {
            $product = $this->service->getProductBySlug($slug);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data produk berhasil diambil',
                'data' => new ProductResource($product->load('category'))
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function store(ProductRequest $request)
    {
        try {
            $product = $this->service->createProduct($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dibuat',
                'data' => new ProductResource($product->load('category'))
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat produk',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function update($id, ProductRequest $request)
    {
        try {
            $product = $this->service->updateProduct($id, $request->validated());

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diperbarui',
                'data' => new ProductResource($product->load('category'))
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui produk',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->service->deleteProduct($id);

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus (soft delete)',
                'data' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus produk',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function trash(Request $request)
    {
        try {
            $trashedProducts = $this->service->getTrashedProducts();

            return response()->json([
                'success' => true,
                'message' => 'Data produk terhapus berhasil diambil',
                'data' => ProductResource::collection($trashedProducts->items()),
                'meta' => [
                    'total' => $trashedProducts->total(),
                    'per_page' => $trashedProducts->perPage(),
                    'current_page' => $trashedProducts->currentPage(),
                    'last_page' => $trashedProducts->lastPage(),
                    'from' => $trashedProducts->firstItem(),
                    'to' => $trashedProducts->lastItem(),
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function restore($id)
    {
        try {
            $result = $this->service->restoreProduct($id);

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan di trash',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dipulihkan',
                'data' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memulihkan produk',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }
}
