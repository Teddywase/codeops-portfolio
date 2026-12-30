<?php

namespace App\Exceptions;

use Exception;

class DomainConflictException extends Exception
{
    public function __construct(
        public readonly string $errorCode,
        string $message,
        public readonly int $status = 409,
    ) {
        parent::__construct($message);
    }
}
