<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Services\UserService;

class UserController extends Controller
{
    /**
     * @var UserService
     */
    protected $userService;
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function update(UpdateUserRequest $updateUserRequest, string $id)
    {
        $updateUser = $this->userService->updateUser($id, $updateUserRequest->validated());
        return response()->json([
            "data" => [
                "message" => "Successfully update user",
                "user" => $updateUser
            ]
        ]);
    }

    public function destroy(string $id)
    {
        $this->userService->deleteUser($id);
        return response()->json(['message' => 'User deleted successfully'], 200);
    }
}
