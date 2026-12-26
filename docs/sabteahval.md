# Civil-registry inquiry (`getEstelam3`)

Client for the Iranian civil-registry (Sabteahval) service exposed through the government services gateway.
Input: national ID + 8-digit Jalali birth date. Output: name, family, father name, death information, exceptions.

## Request
`POST {SABTEAHVAL_BASE_URL}{SABTEAHVAL_EP_ESTELAM3}` with headers `USER_KEY`, `bundle-id`, `Content-Type: application/json`.
The body always contains every field of the provider document (empty string by default), in a fixed order:
`arg0..arg3` (credentials, filled from config), `nin` (10-digit string, leading zeros kept), `birthDate` (e.g. `13680318`), plus optional filters.

## Response and errors
`{ result: { data: { getEstelam3Response: { return: {...} } }, status }, status }`

Three error layers are checked in `BaseSabteahvalService`:
1. HTTP status (network / gateway failures)
2. Gateway status code ≠ 200 (ranges `91xx` validation, `90xxx` gateway)
3. Civil-registry status code ≠ 200/10200 (range `10xxx`)

Validation problems inside the `return` node (`serviceStatus`) raise `SabteahvalException` too.

## Things to know
- **Success is not signalled by `Result`.** In observed successful replies the `Result` flag is absent, so `EstelamResult::$result` is `false`.
  The controller treats a reply as successful when name and family are present.
- **`deathStatus`:** in observed replies a living person has `deathStatus = 1` and `deathDate = null`.
  The controller therefore rejects a person only when `deathDate` is set or the status is not 0/1. Verify against your provider document.
- **Names** (`name`, `family`, `fatherName`, `officeName`) are UTF-8 byte arrays, usually base64 in JSON; `EstelamResult` decodes them.
- **Exceptions:** national IDs can carry exception codes (martyr, suspended, cancelled, marked). For those only `exceptionMessage` is filled; orders are rejected.
- **Limits:** the provider enforces daily limits and working hours.
- **Network access:** the gateway usually only answers requests from whitelisted server IPs. A connection timeout almost always means the server IP is not allowed.
- **Endpoint path** is case-sensitive; confirm it with your provider and set `SABTEAHVAL_EP_ESTELAM3`.
- Response bodies are never logged (they contain personal data).

## Code map
| File | Role |
|---|---|
| `BaseSabteahvalService` | HTTP call, three-layer error handling, `return` node extraction |
| `GetEstelam3Service` | the getEstelam3 service (`fetch`, `fetchFromArray`) |
| `EstelamPayload` + `HasConsumerCredentialArgs` | request body, credentials filled from config |
| `EstelamResult` | parsed reply with decoders |
| `SabteahvalSupport` | pure helpers: national-ID checksum, birth-date normalization, error → Persian message |
| `App\Exceptions\SabteahvalException` | status code + raw reply, with range helpers |
