<?php

namespace App\Repositories;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function paginate()
    {
        return Category::paginate(6);
    }

    public function find($id)
    {
        return Category::findOrFail($id);
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update($id,array $data)
    {
        $category = $this->find($id);

        $category->update($data);

        return $category;
    }

    public function delete($id)
    {
        return Category::destroy($id);
    }
}
