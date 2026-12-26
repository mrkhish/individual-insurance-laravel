<?php

namespace App\Exceptions;

use Exception;

/**
 * Error raised by the civil-registry (Sabteahval) services behind the government services gateway.
 *
 * statusCode falls in one of three ranges (per the provider document):
 *  - 10xxx : the request reached the target organization, which returned a final error
 *  - 91xx  : input validation error (never forwarded to the target organization)
 *  - 90xxx : gateway error (not forwarded, or no response received)
 */
class SabteahvalException extends Exception
{
    protected ?int $statusCode;
    protected ?array $rawResponse;

    public function __construct(string $message, ?int $statusCode = null, ?array $rawResponse = null)
    {
        parent::__construct($message);

        $this->statusCode  = $statusCode;
        $this->rawResponse = $rawResponse;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function getRawResponse(): ?array
    {
        return $this->rawResponse;
    }

    /** Input validation error (91xx range)? */
    public function isValidationError(): bool
    {
        return $this->statusCode !== null && $this->statusCode >= 9100 && $this->statusCode < 9200;
    }

    /** Error of the government gateway itself (90xxx range)? */
    public function isGatewayError(): bool
    {
        return $this->statusCode !== null && $this->statusCode >= 90000 && $this->statusCode < 91000;
    }

    /** Request reached the civil registry but it answered with an error (10xxx range)? */
    public function isProviderError(): bool
    {
        return $this->statusCode !== null && $this->statusCode >= 10000 && $this->statusCode < 20000;
    }
}
