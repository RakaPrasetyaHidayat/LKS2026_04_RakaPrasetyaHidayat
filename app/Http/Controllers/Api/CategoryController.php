<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $service)
    {
    }

    public function index(Request $request)
    {
        try {
            $limit = $request->query('limit', 15);
            $categories = $this->service->getAllCategories();

            return response()->json([
                'success' => true,
                'message' => 'Data kategori berhasil diambil',
                'data' => CategoryResource::collection($categories->items()),
                'meta' => [
                    'total' => $categories->total(),
                    'per_page' => $categories->perPage(),
                    'current_page' => $categories->currentPage(),
                    'last_page' => $categories->lastPage(),
                    'from' => $categories->firstItem(),
                    'to' => $categories->lastItem(),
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
            $category = $this->service->getCategoryById($id);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data kategori berhasil diambil',
                'data' => new CategoryResource($category)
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
            $category = $this->service->getCategoryBySlug($slug);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data kategori berhasil diambil',
                'data' => new CategoryResource($category)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function store(CategoryRequest $request)
    {
        try {
            $category = $this->service->createCategory($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dibuat',
                'data' => new CategoryResource($category)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat kategori',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function update($id, CategoryRequest $request)
    {
        try {
            $category = $this->service->updateCategory($id, $request->validated());

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diperbarui',
                'data' => new CategoryResource($category)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui kategori',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->service->deleteCategory($id);

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus',
                'data' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kategori',
                'errors' => ['error' => [$e->getMessage()]]
            ], 500);
        }
    }
}
