<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\ProductService;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $products = $this->service->getAll();
        return response()->json([
            'message' => 'تم استرجاع المنتجات بنجاح',
            'data' => $products
        ], 200);
    }

    public function store(CreateProductRequest $request)
    {
        $product=$this->service->create($request->validated());
        return response()->json([
            'message' => 'تم إنشاء المنتج بنجاح',
            'data' => $product
        ], 201);
    }

    public function show($id)
    {
        $product = $this->service->getById($id);
        return response()->json([
            'message' => 'تم استرجاع المنتج بنجاح',
            'data' => $product
        ], 200);
    }

    public function update(UpdateProductRequest $request,$id)
    {
        $product = $this->service->update($id, $request->validated());
        return response()->json([
            'message' => 'تم تحديث المنتج بنجاح',
            'data' => $product
        ], 200);
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return response()->json([
            'message' => 'تم حذف المنتج بنجاح'
        ], 200);
    }

    public function getProductsByCategory($categoryId)
    {
        $products = $this->service->getProductsByCategory($categoryId);
        return response()->json([
            'message' => 'تم استرجاع المنتجات بنجاح',
            'category_name' => $products->first()->category->name ?? null,
            'products' => $products
        ], 200);
    }
}
