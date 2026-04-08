<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use App\Contracts\Services\AuthServiceInterface;
use App\Contracts\Repositories\AuthRepositoryInterface;

class AuthService implements AuthServiceInterface
{
    protected $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'client';

        $user = $this->authRepository->createUser($data);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'تم التسجيل بنجاح',    
            'user' => $user,
        ]);
    }
     // login function for admin and driver tables which have the same structure as users table but different guards and tokens

    public function login(array $data)
    {
        $user = $this->authRepository->findByEmail($data['email']);         

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new \Exception('بيانات الاعتماد غير صحيحة');                  
        }

        return response()->json([
            'message' => 'تم تسجيل الدخول بنجاح',
            'user' => $user,
            'token' => $user->createToken('auth_token')->plainTextToken,
        ]);
    }
       public function logout($user)
    {
        $user->tokens()->delete();

        return true;
    }

    public function refreshToken($user)
    {
        $user->tokens()->delete();

        return $user->createToken('auth_token')->plainTextToken;
    }
}