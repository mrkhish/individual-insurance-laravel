<?php

namespace App\Exceptions;

use Exception;

/**
 * Error raised by the Central Bank "GSB" services behind the government services gateway.
 *
 * kind:
 *  - network  : could not reach the gateway / invalid HTTP reply
 *  - gateway  : gateway status != 200 (91xx validation, 90xxx gateway)
 *  - provider : the target organization returned a non-200 status (10xxx)
 *  - business : the service replied HasError=true with ErrorCd values (see $errorCodes)
 */
class GsbException extends Exception
{
    public const NETWORK = 'network';
    public const GATEWAY = 'gateway';
    public const PROVIDER = 'provider';
    public const BUSINESS = 'business';

    /** @param string[] $errorCodes */
    public function __construct(
        string $message,
        private string $kind = self::NETWORK,
        private ?int $statusCode = null,
        private array $errorCodes = [],
    ) {
        parent::__construct($message);
    }

    public function kind(): string { return $this->kind; }
    public function getStatusCode(): ?int { return $this->statusCode; }
    /** @return string[] */
    public function errorCodes(): array { return $this->errorCodes; }
}
