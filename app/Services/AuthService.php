<?php

namespace App\Services;


use App\Exceptions\CustomException;
use App\Http\Resources\VendorAccountResource;
use App\Models\Vendor;
use App\Services\Shared\JWTTokenService;
use Illuminate\Support\Facades\Hash;
use Random\RandomException;

class AuthService
{
    public function createVendorAccount(array $data): vendor
    {
        $data['password'] = Hash::make($data['password']);
        return Vendor::create($data);
    }

    /**
     * @throws RandomException
     * @throws CustomException
     */
    public function vendorLogin(array $data): array
    {
        $vendor = Vendor::whereEmail($data['email'])->first();
        if (!$vendor || !Hash::check($data['password'], $vendor->password)) {
            throw new CustomException(message: 'Invalid credentials', code: 401);
        }
        if(!$vendor->is_active) {
            throw new CustomException(message: 'Account is not deactivate, Contact Admin', code: 401);
        }
        return [
            'data' => VendorAccountResource::make($vendor),
            'token' => JWTTokenService::generateToken(['id' => $vendor->id, 'role' => 'Vendor']),
        ];
    }


}
