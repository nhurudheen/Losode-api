<?php

namespace App\Rules;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ProductQuantityValidation implements ValidationRule
{

    public function __construct(protected int $productId){}
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if(!is_numeric($value) || $value <= 0){
            $fail('Quantity must be a greater than 0.');
            return;
        }
        $product = Product::find($this->productId);
        if(!$product){
            $fail('Product not found.');
            return;
        }
        if($product->quantity < $value){
            $fail("Not enough quantity in stock for {$product->name}.");
        }
    }
}
