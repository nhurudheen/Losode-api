<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorAccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return  [
            'vendorId' => $this->id ?? null,
            'firstname' =>  $this->firstname ?? null,
            'lastname' =>  $this->lastname ?? null,
            'businessName' =>  $this->business_name ?? null,
            'businessAddress' =>  $this->business_address ?? null,
        ];
    }
}
