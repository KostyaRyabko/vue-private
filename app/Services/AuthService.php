<?php

namespace App\Services;

use App\Exceptions\ApiService\LoginException;
use App\Helpers\Helper;
use Illuminate\Support\MessageBag;

class AuthService
{
    /**
     * @var ApiService
     */
    private $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * @param string $login
     * @param string $password
     * @return mixed
     */
    public function login(string $login, string $password)
    {
        $user = $this->apiService->login($login, $password);
        if (is_array($user) && isset($user['error'])) {
            return $user;
        }
        session()->put('token', $user->token);
        session()->put('user', $user);
        return $user;
    }

    /**
     * @param string $token
     * @return mixed
     * @throws LoginException
     */
    public function autoLogin(string $token)
    {
        $user = $this->apiService->autoLogin($token);
        session()->put('token', $user->data->token);
        session()->put('user', $user->data);

        return $user;
    }

    /**
     * @param string $token
     * @return mixed
     * @throws LoginException
     */
    public function verifyToken(string $token)
    {
        return $this->apiService->autoLogin($token);
    }

    /**
     * @param string $oldPassword
     * @param string $newPassword
     * @return mixed
     * @throws \App\Exceptions\ApiService\ChangePasswordException
     */
    public function changePassword(string $oldPassword, string $newPassword, bool $redirectAfterException = true)
    {
        return $this->apiService->changePassword(session('token'), $oldPassword, $newPassword, $redirectAfterException);
    }

    /**
     * @param string $password
     * @throws \App\Exceptions\ApiService\ChangePasswordException
     */
    public function tokenChangePassword(string $token, string $password)
    {
        $user = $this->apiService->tokenChangePassword($token, $password);
    }

    public function logout(): void
    {
//        $this->apiService->logout(session('token'));
        Helper::forgetSessionVars();
    }

    /**
     * @param string $email
     * @throws \App\Exceptions\ApiService\ResetPasswordException
     */
    public function resetPassword(string $email): void
    {
        $this->apiService->resetPassword($email);
    }
}
