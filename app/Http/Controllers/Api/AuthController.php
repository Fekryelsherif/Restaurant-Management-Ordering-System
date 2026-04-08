<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\AuthServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;



class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthServiceInterface $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request)
    {
        $result = $this->authService->register($request->validated());

        return response()->json([
            'message' => 'تم التسجيل بنجاح',
            'user' => $result['user'],
            'token' => $result
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        try {

            $result = $this->authService->login($request->validated());

            return response()->json([
                'message' => 'تم تسجيل الدخول بنجاح',
                'user' => $result['user'],
                'token' => $result
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function logout()
    {
        $this->authService->logout(auth()->user());

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }

    public function refresh()
    {
        $token = $this->authService->refreshToken(auth()->user());

        return response()->json([
            'message' => 'تم تحديث التوكن بنجاح',
            'token' => $token,
            'user' => auth()->user()
        ]);
    }



   


}
