<?php

namespace App\Http\Controllers\api\v1;

use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateVendorAccountRequest;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use App\Traits\JsonResponseTrait;
use Illuminate\Http\JsonResponse;
use Random\RandomException;


class AuthController extends Controller
{
    use JsonResponseTrait;
    public function __construct(private readonly AuthService $authService) {
    }

    public function createVendorAccount(CreateVendorAccountRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->successResponse( message: 'Vendor account created successfully');
    }

    /**
     * @throws RandomException
     * @throws CustomException
     */
    public function vendorLogin(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->successDataResponse(data:$this->authService->vendorLogin($data), message: 'Login Successful');
    }

}
