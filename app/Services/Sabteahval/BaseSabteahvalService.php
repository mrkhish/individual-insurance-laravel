<?php

namespace App\Services\Sabteahval;

use App\Exceptions\SabteahvalException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Shared base for the civil-registry services (getEstelam3 and similar).
 *
 * All of them share one response/error structure:
 * {
 *   "result": {
 *     "data": { "<serviceName>Response": { "return": {...} } },
 *     "status": { "statusCode": 200, "message": "OK" }   // 10xxx on error (target organization)
 *   },
 *   "status": { "statusCode": 200, "message": "OK" }      // 90xxx / 91xx on error (gateway)
 * }
 */
abstract class BaseSabteahvalService
{
    public function __construct(
        protected ?string $baseUrl = null,
        protected ?string $userKey = null,
        protected ?string $bundleId = null,
    ) {
        $this->baseUrl  = $baseUrl  ?? config('sabteahval.base_url');
        $this->userKey  = $userKey  ?? config('sabteahval.user_key');
        $this->bundleId = $bundleId ?? config('sabteahval.bundle_id');
    }

    /** Endpoint key inside config('sabteahval.endpoints.*'), e.g. 'get_estelam3'. */
    abstract protected function endpointKey(): string;

    /** Name of the response key in the reply, e.g. 'getEstelam3Response'. */
    abstract protected function responseKey(): string;

    /** Label used in log/error messages. */
    abstract protected function logLabel(): string;

    /**
     * Performs the HTTP call and returns the "return" node, after passing all three error layers
     * (network/HTTP, gateway, target organization).
     *
     * @throws SabteahvalException
     */
    protected function callAndExtractReturn(array $body): array
    {
        $json = $this->call($body);

        $return = $json['result']['data'][$this->responseKey()]['return'] ?? null;

        if (! is_array($return)) {
            throw new SabteahvalException(
                'Unexpected response structure (the "return" key was not found).',
                null,
                $json
            );
        }

        return $return;
    }

    /**
     * Raw HTTP call returning the full JSON reply (after the three error checks).
     *
     * @throws SabteahvalException
     */
    protected function call(array $body): array
    {
        $endpointPath = config("sabteahval.endpoints.{$this->endpointKey()}");
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpointPath, '/');

        try {
            $response = Http::withHeaders([
                    'USER_KEY'     => $this->userKey,
                    'bundle-id'    => $this->bundleId,
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ])
                ->timeout(config('sabteahval.timeout', 30))
                ->connectTimeout(config('sabteahval.connect_timeout', 10))
                ->retry(
                    config('sabteahval.retry_times', 1),
                    config('sabteahval.retry_sleep_ms', 200)
                )
                ->post($url, $body);
        } catch (ConnectionException $e) {
            Log::error("sabteahval.{$this->logLabel()}.connection_error", ['message' => $e->getMessage()]);
            throw new SabteahvalException('Could not reach the government services gateway: ' . $e->getMessage());
        }

        // HTTP-level error
        if ($response->failed()) {
            // Never log the response body: it may contain personal data
            Log::error("sabteahval.{$this->logLabel()}.http_error", ['http_status' => $response->status()]);

            throw new SabteahvalException(
                "HTTP error {$response->status()} from the government services gateway",
                $response->status(),
                $this->safeJson($response)
            );
        }

        $json = $this->safeJson($response);

        if ($json === null) {
            throw new SabteahvalException('The gateway reply is not valid JSON.');
        }

        // Layer 1: gateway status (91xx and 90xxx ranges)
        $gatewayStatusCode = $json['status']['statusCode'] ?? null;
        $gatewayMessage    = $json['status']['message'] ?? 'Unknown gateway reply';

        if ($gatewayStatusCode !== null && (int) $gatewayStatusCode !== 200) {
            throw new SabteahvalException(
                "Gateway error (code {$gatewayStatusCode}): {$gatewayMessage}",
                (int) $gatewayStatusCode,
                $json
            );
        }

        // Layer 2: target organization (civil registry) status (10xxx range)
        $providerStatusCode = $json['result']['status']['statusCode'] ?? null;
        $providerMessage    = $json['result']['status']['message'] ?? 'Unknown civil-registry reply';

        if ($providerStatusCode !== null && (int) $providerStatusCode !== 200 && (int) $providerStatusCode !== 10200) {
            throw new SabteahvalException(
                "Civil-registry error (code {$providerStatusCode}): {$providerMessage}",
                (int) $providerStatusCode,
                $json
            );
        }

        return $json;
    }

    protected function safeJson($response): ?array
    {
        try {
            return $response->json();
        } catch (\Throwable) {
            return null;
        }
    }
}
