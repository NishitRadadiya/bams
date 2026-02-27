<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Http\Requests\AdminUserLoginRequest;

class AdminUserLoginController extends Controller
{ 
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:'.ADMIN_GUARD_API, ['except' => ['login']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(AdminUserLoginRequest $request)
    {
        $field = filter_var($request->username,FILTER_VALIDATE_EMAIL)? 'email': 'username';

        $credentials = [$field =>$request->username, 'password' =>$request->password];

        if (! $token = auth(ADMIN_GUARD_API)->attempt($credentials)) {
            return response()->json(['error' => 'These credentials do not match our records.'], CODE_UNAUTHORISED);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        $user=auth(ADMIN_GUARD_API)->user();
        return response()->json($user);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth(ADMIN_GUARD_API)->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth(ADMIN_GUARD_API)->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth(ADMIN_GUARD_API)->factory()->getTTL() * 60
        ]);
    }
}
