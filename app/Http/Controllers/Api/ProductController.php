<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
class ProductController extends Controller
{
    public function __construct(protected ProductService $service) {}
    public function index() { $this->authorize('viewAny', Product::class); return response()->json(['message' => 'Retrieved successfully.', 'data' => $this->service->getAll()]); }
    public function store(CreateProductRequest $request) { $this->authorize('create', Product::class); return response()->json(['message' => 'Created successfully.', 'data' => $this->service->create($request->validated())], 201); }
    public function show(int $id) { $item = $this->service->getById($id); $this->authorize('view', $item); return response()->json(['message' => 'Retrieved successfully.', 'data' => $item]); }
    public function update(UpdateProductRequest $request, int $id) { $item = $this->service->getById($id); $this->authorize('update', $item); return response()->json(['message' => 'Updated successfully.', 'data' => $this->service->update($id, $request->validated())]); }
    public function destroy(int $id) { $item = $this->service->getById($id); $this->authorize('delete', $item); $this->service->delete($id); return response()->json(['message' => 'Deleted successfully.']); }

    public function getProductsByCategory(int $categoryId)
    {
        $this->authorize('viewAny', Product::class);
        $products = $this->service->getProductsByCategory($categoryId);
        return response()->json(['message' => 'Products retrieved successfully.', 'category_name' => $products->first()?->category?->name, 'products' => $products]);
    }
}
