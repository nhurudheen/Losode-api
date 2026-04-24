<?php

namespace App\DTO;

readonly class ProductRequestDTO
{
    public function __construct(
        public string $name,
        public string $description,
        public float $price,
        public int $quantity,
        public int $vendor_id,
    ) {
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'vendor_id' => $this->vendor_id,
        ];
    }
}
