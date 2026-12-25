<?php

namespace App\Services\Otp;

interface OtpChannel
{
    public function name(): string;

    /** Is this channel configured and enabled? */
    public function enabled(): bool;

    /** @throws \Throwable when sending fails */
    public function send(string $mobile, string $code): void;
}
