<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
        
    }

    public function register(RegisterRequest $request)
    {
        return $this->userService->register($request->validated());
    }
}
