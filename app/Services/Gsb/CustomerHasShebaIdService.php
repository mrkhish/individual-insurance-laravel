<?php

namespace App\Services\Gsb;

use App\Exceptions\GsbException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Client of the Central Bank "CustomerHasShebaId" service:
 * does this IBAN (Sheba) belong to the customer with this national ID?
 *
 * Reply layers (same pattern as the other government gateway services):
 *  1. HTTP status
 *  2. gateway status   {"status": {"statusCode": 200}}          (91xx / 90xxx on error)
 *  3. provider status  {"result": {"status": {"statusCode": 200}}} (10xxx on error)
 *  4. service result   CustomerHasShebaIdResult { ReturnValue, HasError, Errors[] }
 *
 * No automatic retry: every call consumes the purchased quota (pid), and the check is not time-critical.
 * Never log the national ID, the Sheba or the response body (personal data).
 */
class CustomerHasShebaIdService
{
    /**
     * @return bool true = the Sheba belongs to the national ID, false = it does not
     * @throws GsbException
     */
    public function check(string $nationalId, string $sheba, string $ownerType = GsbSupport::OWNER_REAL_IRANIAN): bool
    {
        $url = rtrim((string) config('gsb.base_url'), '/') . '/' . ltrim((string) config('gsb.endpoints.customer_has_sheba'), '/');
        $basic = base64_encode(config('gsb.cbi_username') . ':' . config('gsb.cbi_password'));

        try {
            $response = Http::withHeaders([
                    'USER_KEY'        => (string) config('gsb.user_key'),
                    'bundle-id'       => (string) config('gsb.bundle_id'),
                    'X_Authorization' => 'Basic ' . $basic,
                    'Content-Type'    => 'application/json',
                    'Accept'          => 'application/json',
                ])
                ->timeout((int) config('gsb.timeout', 20))
                ->connectTimeout((int) config('gsb.connect_timeout', 10))
                ->post($url, [
                    'accountOwnerType' => $ownerType,
                    'nationalId'       => $nationalId,
                    'legalId'          => '0',
                    'shebaId'          => $sheba,
                ]);
        } catch (ConnectionException $e) {
            Log::error('gsb.customer_has_sheba.connection_error', ['message' => $e->getMessage()]);
            throw new GsbException('Could not reach the government services gateway.', GsbException::NETWORK);
        }

        if ($response->failed()) {
            Log::error('gsb.customer_has_sheba.http_error', ['http_status' => $response->status()]);
            throw new GsbException("HTTP error {$response->status()} from the gateway.", GsbException::NETWORK, $response->status());
        }

        $json = $response->json();
        if (!is_array($json)) {
            throw new GsbException('The gateway reply is not valid JSON.', GsbException::NETWORK);
        }

        return $this->parse($json);
    }

    /**
     * Parses a decoded reply. Public so it can be tested with sample replies.
     *
     * @throws GsbException
     */
    public function parse(array $json): bool
    {
        $gw = $json['status']['statusCode'] ?? null;
        if ($gw !== null && (int) $gw !== 200) {
            throw new GsbException('Gateway error (code ' . $gw . ').', GsbException::GATEWAY, (int) $gw);
        }

        $prov = $json['result']['status']['statusCode'] ?? null;
        if ($prov !== null && !in_array((int) $prov, [200, 10200], true)) {
            throw new GsbException('Provider error (code ' . $prov . ').', GsbException::PROVIDER, (int) $prov);
        }

        $res = $json['result']['data']['CustomerHasShebaIdResponse']['CustomerHasShebaIdResult'] ?? null;
        if (!is_array($res)) {
            throw new GsbException('Unexpected response structure.', GsbException::PROVIDER);
        }

        if (GsbSupport::toBool($res['HasError'] ?? false) === true) {
            $codes = array_column(GsbSupport::extractErrors($res['Errors'] ?? []), 'code');
            throw new GsbException('Service error (codes ' . implode(',', $codes) . ').', GsbException::BUSINESS, null, $codes);
        }

        $match = GsbSupport::toBool($res['ReturnValue'] ?? null);
        if ($match === null) {
            throw new GsbException('Unexpected response structure (ReturnValue).', GsbException::PROVIDER);
        }

        return $match;
    }
}
