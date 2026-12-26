<?php

namespace App\Services\Sabteahval;

use App\Exceptions\SabteahvalException;

/**
 * Client of the civil-registry getEstelam3 web service (national ID + birth date → identity).
 */
class GetEstelam3Service extends BaseSabteahvalService
{
    protected function endpointKey(): string
    {
        return 'get_estelam3';
    }

    protected function responseKey(): string
    {
        return 'getEstelam3Response';
    }

    protected function logLabel(): string
    {
        return 'getEstelam3';
    }

    /**
     * Calls the getEstelam3 service.
     *
     * @throws SabteahvalException
     */
    public function fetch(EstelamPayload $payload): EstelamResult
    {
        $return = $this->callAndExtractReturn($payload->toArray());

        if (isset($return['serviceStatus']) && is_array($return['serviceStatus'])) {
            $first    = $return['serviceStatus'][0] ?? [];
            $errMsg   = $first['message'] ?? 'Input validation error';
            $errCodes = $first['status'] ?? [];
            $errCode  = is_array($errCodes) ? ($errCodes[0] ?? null) : $errCodes;

            throw new SabteahvalException(
                "Service validation error (code {$errCode}): {$errMsg}",
                $errCode !== null ? (int) $errCode : null,
                $return
            );
        }

        return EstelamResult::fromReturnNode($return);
    }

    /** Convenience: build the payload from a plain array and call the service. */
    public function fetchFromArray(array $inputs): EstelamResult
    {
        return $this->fetch(EstelamPayload::fromArray($inputs));
    }
}
