<?php

namespace App\Http\Controllers\api\v1;

use App\Enum\CacheDomainEnum;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use App\Support\Cache\CacheConfig;
use App\Support\Validation\QueryParamValidator;
use App\Traits\JsonResponseTrait;
use App\Traits\PaginationResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    use JsonResponseTrait, PaginationResponseTrait;

    public function __construct(readonly private ProductService $productService) {
    }

    public function createProduct(CreateProductRequest $request):JsonResponse
    {
        $data = $request->dto();
        $this->productService->createProduct($data);
        return $this->successResponse(message: 'Product created successfully');
    }

    public function listProducts(Request $request):JsonResponse
    {
        $productList = $this->productService->listVendorProducts($request);
        return $this->cachePaginateResponse( ProductResource::class, $productList);
    }

    /**
     * @throws CustomException
     */
    public function updateProduct(UpdateProductRequest $request):JsonResponse
    {
        $data = $request->validated();
        $this->productService->updateProduct($data);
        return $this->successResponse(message: 'Product updated successfully');
    }

    /**
     * @throws CustomException
     */
    public function deleteProduct(Request $request):JsonResponse
    {
        ['productId' => $productId] = QueryParamValidator::getRequiredParams($request, ['productId']);
        $this->productService->deleteProduct($productId, $request->user()->id);
        return $this->successResponse(message: 'Product deleted successfully');
    }

    /**
     * @throws CustomException
     */
    public function changeProductStatus(Request $request):JsonResponse
    {
        ['productId' => $productId] = QueryParamValidator::getRequiredParams($request, ['productId']);
        return $this->successResponse(message: $this->productService->changeProductStatus($productId, $request->user()->id));
    }

}
