<?php

namespace App\Services\Sabteahval;

use RuntimeException;

/**
 * Civil-registry inquiry (getEstelam4) error.
 * $userMessage is a safe, user-facing (Persian) message; technical details live only in getMessage().
 */
class Estelam4Exception extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $userMessage,
        public readonly ?string $errorCode = null,
        public readonly ?string $traceId = null,
        public readonly bool $retryable = false,
    ) {
        parent::__construct($message);
    }
}
