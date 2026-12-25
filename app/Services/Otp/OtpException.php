<?php

namespace App\Services\Otp;

class OtpException extends \RuntimeException
{
    public function __construct(string $message, public int $status = 422, public ?int $retryAfter = null)
    {
        parent::__construct($message);
    }
}
