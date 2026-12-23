<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Category;
use App\Models\Product;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginate()
    {
        return Product::with('category')->paginate(6);
    }

    public function find($id)
    {
        return Product::with('category')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update($id,array $data)
    {
        $product = $this->find($id);

        $product->update($data);

        return $product;
    }

    public function delete($id)
    {
        return Product::destroy($id);
    }

    public function getProductsByCategory($categoryId)
    {
        Category::findOrFail($categoryId);
        return Product::with('category')->where('category_id', $categoryId)->get();
    }
}
