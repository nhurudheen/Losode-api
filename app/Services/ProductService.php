<?php

namespace App\Services;

use App\DTO\ProductRequestDTO;
use App\Enum\CacheDomainEnum;
use App\Exceptions\CustomException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\Cache\CacheConfig;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProductService
{

    public function createProduct(ProductRequestDTO $productRequestDTO):bool
    {
        Product::create($productRequestDTO->toArray());
        self::productCacheFlush($productRequestDTO->vendor_id);
        return true;
    }

    public function listVendorProducts(Request $request)
    {
        $vendorId = $request->user()->id;
        $all = $request->boolean('all');
        $suffix = $all ? "all" : "page:{$request->get('page', 1)}";
        $tag = CacheConfig::vendorTag($vendorId);
        return CacheConfig::list(
            CacheDomainEnum::VENDOR_PRODUCT_LIST,
            fn() => self::getVendorProducts($vendorId, $all), "vendor:{$vendorId}:{$suffix}", $tag);
    }

    public function listAllProducts(Request $request)
    {
        $all = $request->boolean('all');
        $page = $request->get('page', 1);
        $suffix = $all ? "all" : "page:{$page}";

        return CacheConfig::list(CacheDomainEnum::PRODUCT_LIST, fn() => self::getAllProducts($all), $suffix);
    }

    /**
     * @throws CustomException
     */
    public function updateProduct(array $data):bool
    {
        $product = Product::find($data['product_id']);
        if (!$product) {
            throw new CustomException(message: 'Product not found', code: 404);
        }
        $product->update( array_filter($data, fn($value) => $value !== null));
        self::productCacheFlush($product->vendor_id);
        return true;
    }

    /**
     * @throws CustomException
     */
    public function deleteProduct(int $productId, int $vendorId):bool
    {
        $product = Product::find($productId);
        if (!$product) {
            throw new CustomException(message: 'Product not found', code: 404);
        }
        if ($product->vendor_id != $vendorId) {
            throw new CustomException(message: 'You cannot delete product not associated to you', code: 404);
        }
        $product->delete();
        self::productCacheFlush($vendorId);
        return true;
    }

    /**
     * @throws CustomException
     */
    public function changeProductStatus(int $productId, int $vendorId):string
    {
        $product = Product::find($productId);
        if (!$product) {
            throw new CustomException(message: 'Product not found', code: 404);
        }
        if ($product->vendor_id != $vendorId) {
            throw new CustomException(message: 'You cannot delete product not associated to you', code: 404);
        }
        $product->status = !$product->status;
        $product->save();
        self::productCacheFlush($vendorId);
        return $product->status ? 'Product is now active' : 'Product is now inactive';
    }

    /**
     * @throws CustomException
     */
    public function fetchProduct(int $productId, bool $isVendorFetched = false):Product
    {
        $relation = $isVendorFetched ? ['vendor', 'orders'] : ['vendor'];
        $product = Product::with($relation)
            ->whereId($productId)
            ->whereStatus(true)
            ->first();
        if (!$product) {
            throw new CustomException(message: 'Product not found', code: 404);
        }
        return $product;
    }

    public function searchActiveProduct(string $productName): Builder
    {
        return Product::whereStatus(true)
            ->where('name', 'LIKE', "%{$productName}%")
            ->latest('id');
    }


    public function orderPurchase(array $data): string
    {
        return DB::transaction(function () use ($data) {
            //Create order
            $orderNumber = generateRandomAlphanumeric(7);
            $totalOrderAmount = 0;
            $data['order_number'] = $orderNumber;
            $data['total_amount'] = $totalOrderAmount;
            $order = Order::create($data);

            $vendors = [];
            foreach ($data['products'] as $product) {
                $productData = Product::find($product['product_id']);
                $totalOrderAmount += $product['quantity'] * $productData->price;

                //Reduce stock and create order item
                $productData->quantity -= $product['quantity'];
                $productData->save();
                $product['vendor_id'] = $productData->vendor_id;
                $product['order_id'] = $order->id;
                OrderItem::create($product);

                $vendors[$productData->vendor_id] = true;
            }
            $order->update(['total_amount' => $totalOrderAmount]);

            //Clear product list cache
            foreach ($vendors as $vendorId => $value) {
                self::productCacheFlush($vendorId);
            }
            return $orderNumber;
        });

    }

    private function productCacheFlush(int $vendorId): void
    {
        CacheConfig::flush(CacheDomainEnum::PRODUCT_LIST);
        CacheConfig::flushVendor(CacheDomainEnum::VENDOR_PRODUCT_LIST, $vendorId);
    }
    private function getVendorProducts(int $vendorId, bool $all): Collection|LengthAwarePaginator
    {
        $query = Product::whereVendorId($vendorId)
            ->latest('created_at');
        return $all ? $query->get() : $query->paginate(10);
    }

    private function getAllProducts(bool $all = false):LengthAwarePaginator|Collection
    {
        $query = Product::whereStatus(true)
            ->latest('created_at');
        return $all ? $query->get() : $query->paginate(10);
    }
}
