<?php

namespace App\Exceptions;

use App\Traits\JsonResponseTrait;
use Exception;
use Illuminate\Http\JsonResponse;

class CustomException extends Exception
{
    use JsonResponseTrait;
    public mixed $data;
    public function __construct(string $message = null, int $code = 422, mixed $data = null)
    {
        parent::__construct($message ?? '', $code);
        $this->data = $data ?? [];
    }

    public function getData(): mixed
    {
        return $this->data;
    }

    public function render(): JsonResponse
    {
        if (!empty($this->data)) {
            return $this->errorDataResponse($this->data, $this->getCode(), $this->getMessage());
        }
        return $this->errorResponse($this->getCode(), $this->getMessage());
    }
}
