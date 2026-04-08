<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CreateCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $categories = $this->service->getAll();
        return response()->json([
            'message' => 'تم استرجاع التصنيفات بنجاح',
            'data' => $categories
        ], 200);
    }

    public function store(CreateCategoryRequest $request)
    {
        $category = $this->service->create($request->validated());
        return response()->json([
            'message' => 'تم إنشاء التصنيف بنجاح',
            'data' => $category
        ], 201);
    }

    public function show($id)
    {
        $category = $this->service->getById($id);
        return response()->json([
            'message' => 'تم استرجاع التصنيف بنجاح',
            'data' =>$category
        ], 200);
    }

    public function update(UpdateCategoryRequest $request,$id)
    {
        $category = $this->service->update($id, $request->validated());
        return response()->json([
            'message' => 'تم تحديث التصنيف بنجاح',
            'data' => $category
        ], 200);
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return response()->json([
            'message' => 'تم حذف التصنيف بنجاح'
        ], 200);
    }
}
