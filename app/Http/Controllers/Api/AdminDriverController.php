<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminDriver\CreateDriverRequest;
use App\Http\Requests\AdminDriver\UpdateDriverRequest;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;
class AdminDriverController extends Controller
{
    public function index() { $this->authorize('viewAny', Driver::class); return response()->json(['message' => 'Drivers retrieved successfully.', 'drivers' => Driver::latest()->paginate(15)]); }
    public function gettAllAvailableDrivers() { $this->authorize('viewAny', Driver::class); return response()->json(['message' => 'Available drivers retrieved successfully.', 'drivers' => Driver::where('is_available', true)->latest()->paginate(15)]); }
    public function store(CreateDriverRequest $request)
    {
        $this->authorize('create', Driver::class);
        $data = $request->validated(); unset($data['password_confirmation']);
        $data['password'] = Hash::make($data['password']);
        $data['is_available'] = $data['is_available'] ?? true;
        return response()->json(['message' => 'Driver created successfully.', 'driver' => Driver::create($data)], 201);
    }
    public function show(int $id) { $driver = Driver::findOrFail($id); $this->authorize('view', $driver); return response()->json(['message' => 'Driver retrieved successfully.', 'driver' => $driver]); }
    public function update(UpdateDriverRequest $request, int $id)
    {
        $driver = Driver::findOrFail($id); $this->authorize('update', $driver);
        $data = $request->validated(); unset($data['password_confirmation']);
        if (isset($data['password'])) $data['password'] = Hash::make($data['password']);
        $driver->update($data);
        return response()->json(['message' => 'Driver updated successfully.', 'driver' => $driver->fresh()]);
    }
    public function destroy(int $id) { $driver = Driver::findOrFail($id); $this->authorize('delete', $driver); $driver->delete(); return response()->json(['message' => 'Driver deleted successfully.']); }
}
