<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'productId' => $this->id ?? null,
            'name' => $this->name ?? null,
            'description' => $this->description ?? null,
            'price' => $this->price ?? null,
            'quantity' => $this->quantity ?? null,
            'status' => $this->status ? 'Active' : 'Inactive',
            'businessInformation' => $this->whenLoaded('vendor', function () {
                return [
                    'businessName' => $this->vendor->business_name ?? null,
                    'businessAddress' => $this->vendor->business_address ?? null,
                ];
            })
        ];
    }
}
