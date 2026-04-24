<?php

namespace App\Http\Requests;

use App\Helpers\BaseRequest;
use App\Support\Validation\RuleExt;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends BaseRequest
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
            'product_id' => ['required', 'integer',
                RuleExt::extraExist('products', ['vendor_id' => $this->user()->id], 'id')->setMessage('Invalid product id.')],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'name' => ['nullable', 'string', 'max:50'],
        ];
    }
}
