<?php

namespace App\Exceptions;

use App\Traits\HasJsonResponses;
use Exception;
use Illuminate\Http\JsonResponse;
use Throwable;

class JsonException extends Exception
{
    use HasJsonResponses;

    public function __construct(
        string $message = 'Something went wrong.',
        protected ?array $errors = null,
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function render($request): JsonResponse
    {
        return $this->format(
            message: $this->getMessage(),
            status: 400
        );
    }
}
