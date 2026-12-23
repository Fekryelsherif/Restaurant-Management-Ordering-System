<?php
namespace App\Services;
use App\Contracts\Repositories\AuthRepositoryInterface;
use App\Contracts\Services\AuthServiceInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
class AuthService implements AuthServiceInterface
{
    public function __construct(protected AuthRepositoryInterface $authRepository) {}
    public function register(array $data)
    {
        unset($data['role'], $data['password_confirmation']);
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'client';
        $user = $this->authRepository->createUser($data);
        return ['user' => $user, 'token' => $user->createToken('auth_token')->plainTextToken];
    }
    public function login(array $data)
    {
        $user = $this->authRepository->findByEmail($data['email']);
        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new AuthenticationException('Invalid credentials.');
        }
        return ['user' => $user, 'token' => $user->createToken('auth_token')->plainTextToken];
    }
    public function logout($user)
    {
        $user->currentAccessToken()?->delete();
        return true;
    }
    public function refreshToken($user)
    {
        $user->currentAccessToken()?->delete();
        return $user->createToken('auth_token')->plainTextToken;
    }
}
