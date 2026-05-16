<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(protected ProductRepository $repository)
    {
    }

    public function getAllProducts()
    {
        return $this->repository->all();
    }

    public function getActiveProducts()
    {
        return $this->repository->getActive();
    }

    public function getActiveWithPagination($perPage = 15)
    {
        return $this->repository->getActiveWithPagination($perPage);
    }

    public function getProductById($id)
    {
        return $this->repository->find($id);
    }

    public function getProductBySlug($slug)
    {
        return $this->repository->findBySlug($slug);
    }

    public function searchProducts($keyword)
    {
        return $this->repository->searchActive($keyword);
    }

    public function filterByCategory($categoryId, $perPage = 15)
    {
        return $this->repository->filterByCategory($categoryId, $perPage);
    }

    public function sortProducts($sort = 'latest', $perPage = 15)
    {
        return $this->repository->getBySort($sort, $perPage);
    }

    public function createProduct(array $data)
    {
        $data['slug'] = Str::slug($data['name']);

        if (isset($data['image']) && $data['image']) {
            $data['image'] = $this->storeImage($data['image']);
        }

        return $this->repository->create($data);
    }

    public function updateProduct($id, array $data)
    {
        $product = $this->getProductById($id);
        
        if (!$product) {
            return null;
        }

        if (isset($data['name']) || isset($data['slug'])) {
            $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        }

        if (isset($data['image'])) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $this->storeImage($data['image']);
        } else {
            unset($data['image']);
        }

        return $this->repository->update($id, $data);
    }

    public function deleteProduct($id)
    {
        return $this->repository->delete($id);
    }

    public function forceDeleteProduct($id)
    {
        $product = $this->repository->findTrashed($id);
        
        if ($product) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            return $this->repository->forceDelete($id);
        }

        return null;
    }

    public function getTrashedProducts()
    {
        return $this->repository->getTrashed();
    }

    public function restoreProduct($id)
    {
        return $this->repository->restore($id);
    }

    private function storeImage($image)
    {
        $filename = Str::random(40) . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('products', $filename, 'public');
    }
}
