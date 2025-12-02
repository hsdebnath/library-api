<?php

namespace App\Http\Controllers;

use App\Domain\Auth\Commands\ChangePasswordCommand;
use App\Domain\Auth\Commands\LoginCommand;
use App\Domain\Auth\Commands\LogoutCommand;
use App\Domain\Auth\Commands\RegisterCommand;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Support\CommandBus;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        private CommandBus $commandBus
    ) {}

    /**
     * @OA\Post(
     *     path="/api/v1/auth/register",
     *     tags={"Authentication"},
     *     summary="Register a new user",
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         required={"name","email","password","password_confirmation"},
     *
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="email", type="string"),
     *         @OA\Property(property="password", type="string"),
     *         @OA\Property(property="password_confirmation", type="string")
     *     )),
     *
     *     @OA\Response(response=201, description="Registered"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $command = new RegisterCommand(
            name: $request->name,
            email: $request->email,
            password: $request->password
        );

        $result = $this->commandBus->dispatch($command);

        return response()->json([
            'data' => [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ],
        ], 201);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/login",
     *     tags={"Authentication"},
     *     summary="Login user",
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         required={"email","password"},
     *
     *         @OA\Property(property="email", type="string"),
     *         @OA\Property(property="password", type="string")
     *     )),
     *
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=400, description="Invalid credentials"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $command = new LoginCommand(
            email: $request->email,
            password: $request->password
        );

        $result = $this->commandBus->dispatch($command);

        return response()->json([
            'data' => [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/logout",
     *     tags={"Authentication"},
     *     summary="Logout user",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function logout(): JsonResponse
    {
        $command = new LogoutCommand(
            user: auth()->user()
        );

        $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/change-password",
     *     tags={"Authentication"},
     *     summary="Change user password",
     *     security={{"sanctum":{}}},
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         required={"current_password","new_password","new_password_confirmation"},
     *
     *         @OA\Property(property="current_password", type="string"),
     *         @OA\Property(property="new_password", type="string"),
     *         @OA\Property(property="new_password_confirmation", type="string")
     *     )),
     *
     *     @OA\Response(response=200, description="Password changed successfully"),
     *     @OA\Response(response=401, description="Current password is incorrect"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $command = new ChangePasswordCommand(
            user: auth()->user(),
            currentPassword: $request->current_password,
            newPassword: $request->new_password
        );

        $result = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Password changed successfully',
            'data' => [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ],
        ]);
    }
}
