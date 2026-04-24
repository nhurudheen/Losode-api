<?php

namespace App\Http\Requests;

use App\Helpers\BaseRequest;
use App\Models\Product;
use App\Support\Validation\RuleExt;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:100'],
            'phone_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:150'],
            'products' => ['required', 'array'],
            'products.*.product_id' => ['required', 'integer', Rule::exists(Product::class, 'id')],
            'products.*.quantity' => ['required', 'integer'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach ($this->products ?? [] as $i => $product) {
                if (!empty($product['product_id']) && !empty($product['quantity'])) {
                    RuleExt::productValidation($product['product_id'])->validate("products.$i.quantity", $product['quantity'],
                            fn ($message) => $validator->errors()->add("products.$i.quantity", $message));
                }
            }
        });
    }
}
