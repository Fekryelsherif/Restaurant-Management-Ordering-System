<?php
namespace App\Http\Controllers\Api;
use App\Contracts\Services\AuthServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
class AuthController extends Controller
{
    public function __construct(protected AuthServiceInterface $authService) {}
    public function register(RegisterRequest $request)
    {
        $result = $this->authService->register($request->validated());
        return response()->json(['message' => 'Registered successfully.', 'user' => $result['user'], 'token' => $result['token']], 201);
    }
    public function login(LoginRequest $request)
    {
        try {
            $result = $this->authService->login($request->validated());
        } catch (AuthenticationException $e) {
            return response()->json(['message' => $e->getMessage()], 401);
        }
        return response()->json(['message' => 'Logged in successfully.', 'user' => $result['user'], 'token' => $result['token']]);
    }
    public function logout(Request $request)
    {
        $this->authService->logout($request->user());
        return response()->json(['message' => 'Logged out successfully.']);
    }
    public function refresh(Request $request)
    {
        return response()->json([
            'message' => 'Token refreshed successfully.',
            'user' => $request->user(),
            'token' => $this->authService->refreshToken($request->user()),
        ]);
    }
}
