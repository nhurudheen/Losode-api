<?php

namespace App\Swagger\Schemas;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="LoginRequestSchema",
 *     type="object",
 *     required={"email","password"},
 *     @OA\Property(property="email", type="string", example="test@losode.com"),
 *     @OA\Property(property="password", type="string", example="Password@123")
 * )
 */
class LoginRequestSchema
{
    // Empty class, annotations only
}
