<?php

namespace App\Swagger\Annotations;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/v1/user/list-product",
 *     summary="List product",
 *     tags={"User"},
 *     @OA\Parameter(
 *          name="page",
 *          in="query",
 *          required=false,
 *          @OA\Schema(type="integer", example=1)
 *      ),
 *      @OA\Parameter(
 *          name="all",
 *          in="query",
 *          required=false,
 *          description="Return all products without pagination",
 *          @OA\Schema(type="boolean", example=false)
 *      ),
 *     @OA\Response(response=200, description="Success")
 * )
 *
 * @OA\Get(
 *        path="/api/v1/user/fetch-product",
 *        summary="Fetch Product",
 *        tags={"User"},
 *        @OA\Parameter(
 *            name="productId",
 *            in="query",
 *            required=true,
 *            description="ID of the product to fetch",
 *            @OA\Schema(type="integer", example=1)
 *        ),
 *        @OA\Response(
 *            response=200,
 *            description="Product fetched successfully"
 *        ),
 *        @OA\Response(
 *            response=404,
 *            description="Product not found"
 *        ),
 *        @OA\Response(
 *            response=401,
 *            description="Unauthorized"
 *        )
 *    )
 *
 *
 * @OA\Get(
 *         path="/api/v1/user/search-product",
 *         summary="Search Product",
 *         tags={"User"},
 *         @OA\Parameter(
 *             name="productName",
 *             in="query",
 *             required=true,
 *             @OA\Schema(type="string", example="Rice")
 *         ),
 *         @OA\Response(
 *             response=200,
 *             description="Product fetched successfully"
 *         ),
 *         @OA\Response(
 *             response=404,
 *             description="Product not found"
 *         ),
 *         @OA\Response(
 *             response=401,
 *             description="Unauthorized"
 *         )
 *     )
 *
 *
 * @OA\Post(
 *      path="/api/v1/user/order-product",
 *      summary="Create Order",
 *      tags={"User"},
 *     @OA\RequestBody(
 *          required=true,
 *         @OA\JsonContent(ref="#/components/schemas/OrderRequestSchema")
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="Success"
 *      )
 *  )
 */
class UserController
{
    // Empty class, annotations only
}
