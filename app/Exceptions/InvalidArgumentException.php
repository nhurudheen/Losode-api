<?php

namespace App\Exceptions;

use App\Traits\JsonResponseTrait;
use Exception;
use Illuminate\Http\JsonResponse;

class InvalidArgumentException extends Exception
{
    use JsonResponseTrait;

    public function __construct(string $message = null, int $code = 400)
    {
        parent::__construct($message, $code);
    }

    public function render(): JsonResponse
    {
        return $this->errorResponse($this->getCode(), $this->getMessage());
    }
}
