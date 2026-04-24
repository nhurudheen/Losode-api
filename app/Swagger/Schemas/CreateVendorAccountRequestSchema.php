<?php

namespace App\Swagger\Schemas;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CreateVendorAccountRequestSchema",
 *     type="object",
 *     required={"firstname","lastname","business_address","email","phone_number","business_name","password", "password_confirmation"},
 *     @OA\Property(property="firstname", type="string", example="John Doe"),
 *     @OA\Property(property="lastname", type="string", example="John Doe"),
 *     @OA\Property(property="business_address", type="string", example="Sample text"),
 *     @OA\Property(property="email", type="string", example="john@gmail.com"),
 *     @OA\Property(property="phone_number", type="string", example="08012345678"),
 *     @OA\Property(property="business_name", type="string", example="John Doe"),
 *     @OA\Property(property="password", type="string", example="Testing@123"),
 *     @OA\Property(property="password_confirmation", type="string", example="Testing@123")
 * )
 */
class CreateVendorAccountRequestSchema
{
    // Empty class, annotations only
}
