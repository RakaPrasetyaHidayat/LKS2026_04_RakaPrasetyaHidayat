<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository extends BaseRepository
{
    protected function setModel()
    {
        $this->model = new Category();
    }

    public function getAllWithCount()
    {
        return $this->model
            ->withCount('products')
            ->paginate(15);
    }

    public function findBySlug($slug)
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function getActive()
    {
        return $this->model->all();
    }

    /**
     * Get a flat collection of category names (for AI context).
     */
    public function getAllNames(): \Illuminate\Support\Collection
    {
        return $this->model->orderBy('name')->pluck('name');
    }
}
