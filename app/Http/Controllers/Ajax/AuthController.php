<?php

namespace App\Http\Controllers\Ajax;

use App\Exceptions\ApiService\ChangePasswordException;
use App\Http\Requests\CreatePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\ApiService;
use \Illuminate\Http\JsonResponse;
use App\Services\AuthService;

class AuthController
{
    /**
     * @var AuthService
     */
    private $authService;

    private $apiService;

    public function __construct(AuthService $authService, ApiService $apiService)
    {
        $this->authService = $authService;
        $this->apiService = $apiService;
    }

    /**
     * @param $token
     *
     * @return JsonResponse
     */
    public function welcome(string $token): JsonResponse
    {
        $user = null;
        try {
            if ($token) $user = $this->authService->verifyToken($token);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Token is not valid.'
            ], 422);
        }
        return response()->json([
            'success' => true,
            'token'=>$token,
            'user' => $user
        ]);
    }

    /**
     * @param string                $token
     * @param CreatePasswordRequest $request
     *
     * @return JsonResponse
     * @throws ChangePasswordException
     */
    public function tokenLogin(string $token, CreatePasswordRequest $request): JsonResponse
    {
        $user = null;
        try {
            if ($token) $user = $this->authService->verifyToken($token);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'login.invalid_token'
            ], 422);
        }

        if(!$user) {
            return response()->json([
                'success' => false,
                'message' => 'login.invalid_token'
            ], 422);
        }

        $this->authService->tokenChangePassword($token, trim($request->get('password')));

        return response()->json([
            'success' => true,
            'email' => $user->data->email
        ]);
    }

    public function ajaxLogin(LoginRequest $request) {
        $user = $this->authService->login(
            trim($request->post('login')),
            trim($request->post('password'))
        );

        if (is_array($user) && isset($user['error'])) {
            return response()->json([
                'success' => false,
                'user' => $user['error']
            ]);
        }

        if ($user->role == config('api-service.role.seller')) {
            if ($request->session()->has('link')) {
                $request->session()->put('customer_id', 231);
            }
            $request->session()->forget('link');
        }
        if ($request->has('remember_me')) {
            cookie()->forever('remember_me', true);
        }
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    public function resetPasswordAjax(ResetPasswordRequest $request): JsonResponse
    {
        $fpInstance = $this->apiService->resetPassword($request->post('email'));
        if (is_array($fpInstance) && isset($fpInstance['error'])) {
            return response()->json([
                'success' => false,
                'message' => $fpInstance['error']
            ]);
        }
        return response()->json([
            'success' => true,
            'message' => __('message.success.reset-password')
        ]);
    }

}
