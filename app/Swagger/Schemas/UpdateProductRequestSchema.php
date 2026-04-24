<?php

namespace App\Swagger\Schemas;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="UpdateProductRequestSchema",
 *     type="object",
 *     required={"product_id"},
 *     @OA\Property(property="product_id", type="integer", example=25),
 *     @OA\Property(property="description", type="string", example=""),
 *     @OA\Property(property="price", type="string", example=""),
 *     @OA\Property(property="quantity", type="string", example=""),
 *     @OA\Property(property="name", type="string", example="")
 * )
 */
class UpdateProductRequestSchema
{
    // Empty class, annotations only
}
