<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository extends BaseRepository
{
    protected function setModel()
    {
        $this->model = new Product();
    }

    public function findBySlug($slug)
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function getActive(array $columns = ['*'])
    {
        return $this->model->where('is_active', true)->get($columns);
    }

    public function getActiveWithPagination($perPage = 15)
    {
        return $this->model
            ->where('is_active', true)
            ->with('category')
            ->paginate($perPage);
    }

    public function searchActive($keyword, array $columns = [])
    {
        if (empty($columns)) {
            $columns = ['name', 'description'];
        }

        $query = $this->model->where('is_active', true);
        
        foreach ($columns as $column) {
            $query->orWhere($column, 'like', "%{$keyword}%");
        }

        return $query->with('category')->paginate(15);
    }

    public function filterByCategory($categoryId, $perPage = 15)
    {
        return $this->model
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->with('category')
            ->paginate($perPage);
    }

    public function getBySort($sort = 'latest', $perPage = 15)
    {
        $query = $this->model->where('is_active', true)->with('category');

        return match($sort) {
            'oldest' => $query->orderBy('created_at', 'asc')->paginate($perPage),
            'price_asc' => $query->orderBy('price', 'asc')->paginate($perPage),
            'price_desc' => $query->orderBy('price', 'desc')->paginate($perPage),
            default => $query->orderBy('created_at', 'desc')->paginate($perPage),
        };
    }

    public function getTrashed()
    {
        return $this->model->onlyTrashed()->paginate(15);
    }

    public function restore($id)
    {
        return $this->model->onlyTrashed()->find($id)?->restore();
    }

    public function findTrashed($id)
    {
        return $this->model->onlyTrashed()->find($id);
    }

    public function forceDelete($id)
    {
        return $this->model->onlyTrashed()->find($id)?->forceDelete();
    }

    /**
     * Count all active products (for AI chatbot context).
     */
    public function countActive(): int
    {
        return $this->model->where('is_active', true)->count();
    }

    /**
     * Get a summary of active products (name and price) for AI context.
     */
    public function getSummaryForAI(int $limit = 10): string
    {
        $products = $this->model
            ->where('is_active', true)
            ->limit($limit)
            ->get(['name', 'price']);

        if ($products->isEmpty()) {
            return 'Belum ada produk aktif.';
        }

        return $products->map(function ($p) {
            return "- {$p->name} (Rp " . number_format($p->price, 0, ',', '.') . ")";
        })->implode("\n");
    }
}
