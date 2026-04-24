<?php

namespace App\Http\Controllers\api\v1;

use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Http\Resources\ProductResource;
use App\Services\AuthService;
use App\Services\ProductService;
use App\Support\Validation\QueryParamValidator;
use App\Traits\JsonResponseTrait;
use App\Traits\PaginationResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use JsonResponseTrait, PaginationResponseTrait;
    public function __construct(readonly private ProductService $productService)
    {
    }

    public function listProduct(Request $request):JsonResponse
    {
        return $this->cachePaginateResponse(ProductResource::class, $this->productService->listAllProducts($request));
    }

    /**
     * @throws CustomException
     */
    public function fetchProduct(Request $request):JsonResponse
    {
        ['productId' => $productId] = QueryParamValidator::getRequiredParams($request, ['productId']);
        return $this->successDataResponse(data: ProductResource::make($this->productService->fetchProduct($productId)));
    }

    public function searchProduct(Request $request):JsonResponse
    {
        ['productName' => $productName] = QueryParamValidator::getRequiredParams($request, ['productName']);
        return $this->paginateResponse(ProductResource::class, $this->productService->searchActiveProduct($productName));
    }

    public function orderProduct(OrderRequest $request):JsonResponse
    {
        $data = $request->validated();
        return $this->successDataResponse(data: ['orderId' => $this->productService->orderPurchase($data)], message: 'Order placed successfully');
    }
}
