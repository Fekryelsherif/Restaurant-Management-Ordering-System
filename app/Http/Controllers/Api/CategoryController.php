<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CreateCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
class CategoryController extends Controller
{
    public function __construct(protected CategoryService $service) {}
    public function index() { $this->authorize('viewAny', Category::class); return response()->json(['message' => 'Retrieved successfully.', 'data' => $this->service->getAll()]); }
    public function store(CreateCategoryRequest $request) { $this->authorize('create', Category::class); return response()->json(['message' => 'Created successfully.', 'data' => $this->service->create($request->validated())], 201); }
    public function show(int $id) { $item = $this->service->getById($id); $this->authorize('view', $item); return response()->json(['message' => 'Retrieved successfully.', 'data' => $item]); }
    public function update(UpdateCategoryRequest $request, int $id) { $item = $this->service->getById($id); $this->authorize('update', $item); return response()->json(['message' => 'Updated successfully.', 'data' => $this->service->update($id, $request->validated())]); }
    public function destroy(int $id) { $item = $this->service->getById($id); $this->authorize('delete', $item); $this->service->delete($id); return response()->json(['message' => 'Deleted successfully.']); }
}
