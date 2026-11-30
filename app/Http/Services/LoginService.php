<?php
namespace App\Http\Services;

use App\Utils\BaseResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
Use App\Utils\Constant;


class LoginService
{

    public function __construct(
        protected BaseResponse $baseResponse
    )
    {}

    public function login(string $username, string $password): JsonResponse
    {
        try {
            $credentials = [
                'email' => $username,
                'password' => $password,
            ];
        // Sử dụng Auth Seesion CSRF SPA để xác thực người dùng
        // if (!Auth::attempt($credentials)) {
        //     return response()->json(['error_code' => 'INVALID_CREDENTIALS', 
        //     'message' => new \InvalidArgumentException('Invalid credentials')], 401);
        // }
        // request()->session()->regenerate();
        // return response()->json(['message' => 'Đăng nhập thành công.'], 200);

        // Sử dụng JWT để xác thực người dùng
            $token = Auth::guard('api')->attempt($credentials);
            if (!$token) {
                    return $this->baseResponse->errorSingle(null, 'Login failed', Constant::$getStatusList['CM_AUTHENTICATION_FAILED'][0], 401);
                }

                $data = [
                    'access_token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
                ];

            return $this->baseResponse->successSingle($data, 'Login successful', Constant::$getStatusList['CM_SUCCESS'][0], 200);
        } catch (\Exception $e) {
            return $this->baseResponse->errorSingle(null, $e, Constant::$getStatusList['CM_ERROR'][0], 500);
        }
       
    }

    public function resetPassword(): JsonResponse
    {
        try {
            $newPassword = Auth::guard('api')->refresh();

            if (!$newPassword) {
                return $this->baseResponse->errorSingle(null, 'Reset password failed', Constant::$getStatusList['CM_AUTHENTICATION_FAILED'][0], 500);
            }

            $payload = Auth::guard('api')->setToken($newPassword)->payload();
            $expiresIn = (int) $payload->get('exp') - (int) $payload->get('iat');

            $data = [
                'new_password' => $newPassword,
                'token_type' => 'bearer',
                'expires_in' => $expiresIn,
            ];

            return $this->baseResponse->successSingle($data, 'Reset password successful', Constant::$getStatusList['CM_SUCCESS'][0], 200);
        }catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            // token đã quá refresh_ttl → bắt buộc login lại
            return $this->baseResponse->errorSingle(
                null,$e,Constant::$getStatusList['CM_AUTHENTICATION_FAILED'][0],401);

        }catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return $this->baseResponse->errorSingle(
                null,$e,Constant::$getStatusList['CM_AUTHENTICATION_FAILED'][0],401);
                
        }catch (\Exception $e) {
            return $this->baseResponse->errorSingle(null, $e, Constant::$getStatusList['CM_ERROR'][0], 500);
        };
    }

    public function logout(): JsonResponse
    {
        try{
            Auth::guard('api')->logout();
            return $this->baseResponse->successSingle(null, 'Logout successful', Constant::$getStatusList['CM_SUCCESS'][0], 200);
        }catch (\Exception $e) {
            return $this->baseResponse->errorSingle(null, $e, Constant::$getStatusList['CM_ERROR'][0], 500);
        }
    }

    public function listUser(): bool
    {
        // Implement the logic to list users here
        return true; // Placeholder return value
    }
}