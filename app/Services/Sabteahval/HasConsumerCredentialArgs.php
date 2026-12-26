<?php

namespace App\Services\Sabteahval;

/**
 * Fills arg0..arg3 from config when the caller did not set them explicitly:
 *   arg0 = service-client username
 *   arg1 = service-client password
 *   arg2 = provider (Keyhan) UserId
 *   arg3 = provider (Keyhan) SerialId
 */
trait HasConsumerCredentialArgs
{
    protected function resolveArg(int $index, ?string $explicit): string
    {
        if ($explicit !== null && $explicit !== '') {
            return $explicit;
        }

        return match ($index) {
            0 => (string) config('sabteahval.consumer_username', ''),
            1 => (string) config('sabteahval.consumer_password', ''),
            2 => (string) config('sabteahval.keyhan_user_id', ''),
            3 => (string) config('sabteahval.keyhan_serial_id', ''),
            default => '',
        };
    }
}
