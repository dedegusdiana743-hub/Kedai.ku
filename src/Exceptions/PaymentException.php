<?php

declare(strict_types=1);

namespace PesanMenu\Exceptions;

use RuntimeException;

final class PaymentException extends RuntimeException
{
    public int $httpStatus;
    public string $errorCode;

    public function __construct(
        string $message = '',
        int $httpStatus = 500,
        string $errorCode = 'PAYMENT_ERROR',
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
        $this->httpStatus = $httpStatus;
        $this->errorCode = $errorCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
}
