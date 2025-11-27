<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiService\LoginException;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\AuthService;
use App\Services\CRM\SyncCustomerService;
use App\TokenStore\TokenCache;
use Dompdf\Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\MessageBag;
use Microsoft\Graph\Graph;

/**
 * AuthController
 */
class AuthController extends Controller
{

    /**
     * @var AuthService
     */
    private $authService;
    /**
     * @var SyncCustomerService
     */
    private $syncCustomerService;

    /**
     * AuthController constructor.
     * @param AuthService $authService
     */
    public function __construct(AuthService $authService, SyncCustomerService $syncCustomerService)
    {
        $this->authService = $authService;
        $this->syncCustomerService = $syncCustomerService;
    }

    /**
     * @return RedirectResponse
     */
    public function signin()
    {
        // Initialize the OAuth client
        $oauthClient = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId' => config('azure.appId'),
            'clientSecret' => config('azure.appSecret'),
            'redirectUri' => config('azure.redirectUri'),
            'urlAuthorize' => config('azure.authority') . config('azure.authorizeEndpoint'),
            'urlAccessToken' => config('azure.authority') . config('azure.tokenEndpoint'),
            'urlResourceOwnerDetails' => '',
            'scopes' => config('azure.scopes')
        ]);

        $authUrl = $oauthClient->getAuthorizationUrl();

        // Save client state so we can validate in callback
        session(['oauthState' => $oauthClient->getState()]);

        // Redirect to AAD signin page
        return redirect()->away($authUrl);
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function callback(Request $request)
    {
        $expectedState = session('oauthState');
        $request->session()->forget('oauthState');
        $providedState = $request->query('state');

        if (!isset($expectedState)) {
            return redirect(route(locale() . '.todo-index'));
        }

        if (!isset($providedState) || $expectedState != $providedState) {
            return redirect(route(locale() . '.todo-index'))
                ->with('error', 'Invalid auth state')
                ->with('errorDetail', 'The provided auth state did not match the expected value');
        }

        $authCode = $request->query('code');
        if (isset($authCode)) {
            $oauthClient = new \League\OAuth2\Client\Provider\GenericProvider([
                'clientId' => config('azure.appId'),
                'clientSecret' => config('azure.appSecret'),
                'redirectUri' => config('azure.redirectUri'),
                'urlAuthorize' => config('azure.authority') . config('azure.authorizeEndpoint'),
                'urlAccessToken' => config('azure.authority') . config('azure.tokenEndpoint'),
                'urlResourceOwnerDetails' => '',
                'scopes' => config('azure.scopes')
            ]);

            try {
                $accessToken = $oauthClient->getAccessToken('authorization_code', [
                    'code' => $authCode
                ]);

                $graph = new Graph();
                $graph->setAccessToken($accessToken->getToken());

                $user = $graph->createRequest('GET', '/me?$select=displayName,mail,mailboxSettings,userPrincipalName')
                    ->setReturnType(\Microsoft\Graph\Model\User::class)
                    ->execute();


                $tokenCache = new TokenCache();
                $tokenCache->storeTokens($accessToken, $user);

                return redirect(route(locale() . '.todo-index'));
            } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
                return redirect(route(locale() . '.todo-index'))
                    ->with('error', 'Error requesting access token')
                    ->with('errorDetail', json_encode($e->getResponseBody()));
            }
        }

        return redirect(route(locale() . '.todo-index'))
            ->with('error', $request->query('error'))
            ->with('errorDetail', $request->query('error_description'));
    }

    public function signout()
    {
        $tokenCache = new TokenCache();
        $tokenCache->clearTokens();
        return redirect(route(locale() . '.todo-index'));
    }

    /**
     * @return Application|Factory|View|RedirectResponse|Redirector
     * @throws LoginException
     */
    public function show(Request $request)
    {

        if ($request->input('varify_token') !== null) {

            $user = $this->authService->autoLogin($request->input('varify_token'));

            if ($user->data->role == config('api-service.role.seller')) {
                $response = redirect(route(locale() . '.seller.customers'));
            } else {
                $response = $user->data->first_login
                    ? redirect(route(locale() . '.profile-show'))
                    : redirect(route(locale() . '.shop-index'));
            }

            return $response;
        }

        return view('login.show');
    }

    /**
     * @return Application|Factory|View|RedirectResponse|Redirector
     * @throws LoginException
     */
    public function welcome($token)
    {

        $user = null;
        try {
            if ($token) {
                $user = $this->authService->verifyToken($token);

                if ($user->data->customer_id) {
                    $this->syncCustomerService->syncByCustomerId($user->data->customer_id);
                }
            }

        } catch (\Exception $ex) {
            // Token verifikation  failed
        }
        return view('login.welcome', [
            'token'=> $token,
            'user' => $user
        ]);
    }

    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     * @throws LoginException
     */
    public function tokenLogin($token, Request $request)
    {
        $user = null;
        try {
            if ($token) $user = $this->authService->verifyToken($token);
        } catch (\Exception $ex) {
            // Token verifikation  failed
        }

        if(!$user) {
            return back()->with('failed', 'login.invalid_token');
        }

        if(!$request->get('password')) {
            return back()->with('failed', 'login.set_password');
        }

        if($request->get('password') != $request->get('password2')) {
            return back()->with('failed', 'login.password_not_match');
        }

        if(strlen($request->get('password')) < 6) {
            return back()->with('failed', 'login.password_to_short');
        }

        $this->authService->tokenChangePassword($token, trim($request->get('password')));
        return redirect(route(locale() .'.auth-login'))->with('success', 'message.success.password_updated')->withInput(['email'=>$user->data->email]);

    }

    /**
     * @param LoginRequest $request
     * @return RedirectResponse|Redirector
     * @throws LoginException
     */
    public function login(LoginRequest $request)
    {
        $user = $this->authService->login(
            trim($request->post('login')),
            trim($request->post('password'))
        );



        if (is_array($user) && isset($user['error'])) {
            return back()->withErrors(__('login.failed'))->withInput();
        }


        if ($user->role == config('api-service.role.seller')) {
            $response = redirect(session('link') ?? route(locale() . '.seller.customers'));
            if ($request->session()->has('link')) {
                $request->session()->put('customer_id', 231);
            }
            $request->session()->forget('link');
        } else if (\App\Helpers\Helper::isBuyerUser()) {
            $response = redirect(route(locale() . '.shop-category', 'clothes'));
        } else {
            $response = $this->getRedirect();
        }
        return $request->has('remember_me')
            ? $response->withCookie(cookie()->forever('remember_me', true))
            : $response;
    }

    public function ajaxLogin(LoginRequest $request) {

    }

    private function getRedirect()
    {
        if (preg_match('/(kategori)|(produkt)|(search-products)/', url()->previous())) {
            return redirect(url()->previous());
        }
        return redirect(route(locale() . '.shop-index'));
    }

    public function logout()
    {
        $this->authService->logout();
        return redirect(route(locale() . '.shop-index'))->withCookie(cookie()->forget('remember_me'));
    }

    /**
     * @param ChangePasswordRequest $request
     * @return RedirectResponse
     * @throws \App\Exceptions\ApiService\ChangePasswordException
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $this->authService->changePassword(
            trim($request->post('old_password')),
            trim($request->post('new_password'))
        );
        return back()->with('success', 'message.success.password_updated');
    }

    /**
     * @return Factory|View
     */
    public function forgotPassword()
    {
        return view('login.forgot');
    }

    /**
     * @param ResetPasswordRequest $request
     * @return RedirectResponse|Redirector
     * @throws \App\Exceptions\ApiService\ResetPasswordException
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $this->authService->resetPassword($request->post('email'));
        return redirect(route(locale() . '.auth-login'))->with('success', 'message.success.reset-password');
    }

    public function resetPasswordAjax(ResetPasswordRequest $request)
    {
        $this->authService->resetPassword($request->post('email'));
        return response()->json([
            'retirect' => route(locale() . '.auth-login'),
            'message' => __('message.success.reset-password')
        ]);
    }

    /**
     * @param FirstLoginChangePasswordRequest $request
     * @return RedirectResponse
     * @throws \App\Exceptions\ApiService\ChangePasswordException
     */
    public function firstLoginChangePassword(FirstLoginChangePasswordRequest $request)
    {
        $this->authService->firstLoginChangePassword(trim($request->post('password')));
        return back()->with('success', 'message.success.password_updated');
    }
}
