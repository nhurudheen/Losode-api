<?php

namespace App\Http\Requests;

use App\DTO\ProductRequestDTO;
use App\Helpers\BaseRequest;
use App\Models\Product;
use App\Support\Validation\RuleExt;
use Illuminate\Contracts\Validation\ValidationRule;

class CreateProductRequest extends BaseRequest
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
            'description' => ['required', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'name' => ['required', 'string', 'max:50',
                RuleExt::extraUnique('products', ['vendor_id' => $this->user()->id, 'status'=> 1], 'name')->setMessage('The product name already exists.')],
        ];
    }

    public function messages():array
    {
        return [
            'name.extra_exist' => 'The product name already exists for such vendor.',
        ];
    }

    public function dto():ProductRequestDTO
    {
        return  new ProductRequestDTO(
            name: $this->input('name'),
            description: $this->input('description'),
            price: $this->input('price'),
            quantity: $this->input('quantity'),
            vendor_id: $this->user()->id,
        );
    }
}
