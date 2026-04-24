<?php

namespace App\Swagger\Annotations;

use OpenApi\Annotations as OA;

/**
 * @OA\Post(
 *     path="/api/v1/vendor/create-product",
 *     summary="Create Product (Vendor)",
 *     tags={"Vendor"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(ref="#/components/schemas/CreateProductRequestSchema")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Product created successfully"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized"
 *     )
 * )
 *
 *
 * @OA\Get(
 *     path="/api/v1/vendor/list-product",
 *     summary="List Vendor Products",
 *     tags={"Vendor"},
 *     @OA\Parameter(
 *         name="page",
 *         in="query",
 *         required=false,
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Parameter(
 *         name="all",
 *         in="query",
 *         required=false,
 *         description="Return all products without pagination",
 *         @OA\Schema(type="boolean", example=false)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of vendor products"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized"
 *     )
 * )
 *
 *
 * @OA\Put(
 *      path="/api/v1/vendor/update-product",
 *      summary="Update Product (Vendor)",
 *      tags={"Vendor"},
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(ref="#/components/schemas/UpdateProductRequestSchema")
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="Product updated successfully"
 *      ),
 *      @OA\Response(
 *          response=401,
 *          description="Unauthorized"
 *      )
 *  )
 *
 *
 * @OA\Delete(
 *      path="/api/v1/vendor/delete-product",
 *      summary="Delete Product",
 *      tags={"Vendor"},
 *      @OA\Parameter(
 *          name="productId",
 *          in="query",
 *          required=true,
 *          description="ID of the product to delete",
 *          @OA\Schema(type="integer", example=1)
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="Product deleted successfully"
 *      ),
 *      @OA\Response(
 *          response=404,
 *          description="Product not found"
 *      ),
 *      @OA\Response(
 *          response=401,
 *          description="Unauthorized"
 *      )
 *  )
 *
 * @OA\Get(
 *       path="/api/v1/vendor/change-product-status",
 *       summary="Change Product Status",
 *       tags={"Vendor"},
 *       @OA\Parameter(
 *           name="productId",
 *           in="query",
 *           required=true,
 *           description="ID of the product to disable or enable",
 *           @OA\Schema(type="integer", example=1)
 *       ),
 *       @OA\Response(
 *           response=200,
 *           description="Product Change successfully"
 *       ),
 *       @OA\Response(
 *           response=404,
 *           description="Product not found"
 *       ),
 *       @OA\Response(
 *           response=401,
 *           description="Unauthorized"
 *       )
 *   )
 * /
 */
class VendorController
{
    // Empty class, annotations only
}
