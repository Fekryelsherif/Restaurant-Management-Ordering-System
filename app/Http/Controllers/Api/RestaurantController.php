<?php
namespace App\Http\Controllers\Api;
use App\Contracts\Services\RestaurantServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Restaurant\CreateRestaurantRequest;
use App\Http\Requests\Restaurant\UpdateRestaurantRequest;
use App\Models\Restaurant;
class RestaurantController extends Controller
{
    public function __construct(protected RestaurantServiceInterface $restaurantService) {}
    public function index() { $this->authorize('viewAny', Restaurant::class); return response()->json(['message' => 'Restaurants retrieved successfully.', 'data' => $this->restaurantService->getAll()]); }
    public function store(CreateRestaurantRequest $request) { $this->authorize('create', Restaurant::class); return response()->json(['message' => 'Restaurant created successfully.', 'data' => $this->restaurantService->create($request->validated())], 201); }
    public function show(int $id) { $restaurant = $this->restaurantService->getById($id); $this->authorize('view', $restaurant); return response()->json(['message' => 'Restaurant retrieved successfully.', 'data' => $restaurant]); }
    public function update(UpdateRestaurantRequest $request, int $id) { $restaurant = $this->restaurantService->getById($id); $this->authorize('update', $restaurant); return response()->json(['message' => 'Restaurant updated successfully.', 'data' => $this->restaurantService->update($id, $request->validated())]); }
    public function destroy(int $id) { $restaurant = $this->restaurantService->getById($id); $this->authorize('delete', $restaurant); $this->restaurantService->delete($id); return response()->json(['message' => 'Restaurant deleted successfully.']); }
}
