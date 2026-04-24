<?php

namespace App\Swagger\Schemas;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="OrderRequestSchema",
 *     type="object",
 *     required={"name","email","phone_number","address","products"},
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", example="john@example.com"),
 *     @OA\Property(property="phone_number", type="string", example="08012345678"),
 *     @OA\Property(property="address", type="string", example="No 20 House"),
 *     @OA\Property(
 *         property="products",
 *         type="array",
 *         @OA\Items(
 *             type="object",
 *             required={"product_id","quantity"},
 *             @OA\Property(property="product_id", type="integer", example=25),
 *             @OA\Property(property="quantity", type="integer", example=2)
 *         )
 *     )
 * )
 */
class OrderRequestSchema
{
    // Annotation only
}
