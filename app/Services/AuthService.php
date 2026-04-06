<?php
namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\Interfaces\AuthServiceInterface;
use Illuminate\Support\Facades\Hash;

class AuthService implements AuthServiceInterface{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository){
        $this->userRepository = $userRepository;
    }

    public function login (string $email, string $password){
        $user = $this->userRepository->findByEmail($email);
        if(!$user){
            return null;
        }
        if(!Hash::check($password, $user->password)){
            return null;
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return $token;
    }
    public function register (array $data){
        $user = $this->userRepository->findByEmail($data['email']);
        if($user){
            return null;
        }
        $data['password'] = Hash::make($data['password']);
        $user = $this->userRepository->createUser($data);
        return $user;
    }
    public function logout (){}
}
