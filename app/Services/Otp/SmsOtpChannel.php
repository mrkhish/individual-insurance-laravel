<?php

namespace App\Services\Otp;

/**
 * Placeholder SMS channel. Implement it once an SMS provider is chosen and set services.sms.enabled=true.
 */
class SmsOtpChannel implements OtpChannel
{
    public function name(): string
    {
        return 'sms';
    }

    public function enabled(): bool
    {
        return (bool) config('services.sms.enabled', false);
    }

    public function send(string $mobile, string $code): void
    {
        // TODO(sms): call the SMS provider API (OTP verification template)
        throw new \RuntimeException('SMS channel is not implemented yet.');
    }
}
