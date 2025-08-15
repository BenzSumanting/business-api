<?php

namespace App\Http\Services;

use App\Http\ApiResponse\ApiResponse;
use App\Http\Repositories\UserRepository;

class UserService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private UserRepository $userRepository)
    {
        //
    }

    public function register(array $data)
    {
        try{
            $user = $this->userRepository->create($data);

            $user->assignRole('shop');

            return ApiResponse::success($user);
        }catch(\Throwable $th)
        {
            return $th;
        }
    }
}
