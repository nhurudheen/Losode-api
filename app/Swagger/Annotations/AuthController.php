<?php

namespace App\Swagger\Annotations;

use OpenApi\Annotations as OA;

/**
 * @OA\Post(
 *     path="/api/v1/auth/create-account",
 *     summary="Create Vendor Account",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(ref="#/components/schemas/CreateVendorAccountRequestSchema")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Success"
 *     )
 * )
 *
 *
 * @OA\Post(
 *      path="/api/v1/auth/login",
 *      summary="Vendor Login",
 *      tags={"Authentication"},
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(ref="#/components/schemas/LoginRequestSchema")
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="Success"
 *      )
 *  )
 *
 *
 */
class AuthController
{
    // Empty class, annotations only
}
