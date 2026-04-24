<?php

namespace App\Swagger\Schemas;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CreateProductRequestSchema",
 *     type="object",
 *     required={"description","price","quantity","name"},
 *     @OA\Property(property="description", type="string", example="Parboiled rice"),
 *     @OA\Property(property="price", type="number", example=5000),
 *     @OA\Property(property="quantity", type="integer", example=10),
 *     @OA\Property(property="name", type="string", example="Rice")
 * )
 */
class CreateProductRequestSchema
{
    // Empty class, annotations only
}
