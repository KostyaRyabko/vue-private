<?php

namespace App\Http\Controllers\Ajax\User;

use App\Exceptions\ApiService\ChangePasswordException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordUserInfoRequest;
use App\Models\Traits\UserLogTrait;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    use UserLogTrait;

    /**
     * @var AuthService
     */
    private $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * @param ChangePasswordUserInfoRequest $request
     *
     * @return JsonResponse
     * @throws ChangePasswordException
     */
    public function changePassword(ChangePasswordUserInfoRequest $request): JsonResponse
    {
        $this->authService->changePassword(
            trim($request->post('old_password')),
            trim($request->post('password')),
            false
        );

        return response()->json();
    }
}
