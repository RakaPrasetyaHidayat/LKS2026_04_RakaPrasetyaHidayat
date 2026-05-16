<?php

namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService
{
    public function __construct(protected CategoryRepository $repository)
    {
    }

    public function getAllCategories()
    {
        return $this->repository->getAllWithCount();
    }

    public function getCategoryById($id)
    {
        return $this->repository->find($id);
    }

    public function getCategoryBySlug($slug)
    {
        return $this->repository->findBySlug($slug);
    }

    public function createCategory(array $data)
    {
        return $this->repository->create($data);
    }

    public function updateCategory($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function deleteCategory($id)
    {
        return $this->repository->delete($id);
    }

    public function searchCategories($keyword)
    {
        return $this->repository->search($keyword, ['name']);
    }
}
