# Civil-registry inquiry (`getEstelam4`)

Client for the Iranian civil-registry (Sabteahval) service exposed through the government services gateway.

- **Request:** `POST {BASE_URL}{PATH}` with headers `USER_KEY`, `bundle-id`, `Content-Type: application/json`.
- **Body:** `arg0..arg3` (service credentials), `nin` (10-digit string, leading zeros kept), `birthDate` (8-digit Jalali number).
- **Response:** `{ result: { data: { getEstelam4Response: {...} }, status }, status }`. Name fields are `byte[]` (UTF-8, usually base64 in JSON) — the parser decodes base64 and falls back to plain text.
- **Header `x-trace-id`:** stored in error logs for reconciliation with the provider.
- **Gender:** `0` = female, `1` = male (output table of the provider document). **Death status:** `0` alive, `1` deceased.
- **Exceptions:** a national ID can carry exception codes (martyr, suspended, cancelled, marked). Orders for such IDs are rejected.
- **Limits:** the provider enforces daily limits and working hours; the client maps those errors to retryable user messages.

## Endpoint path caveat
The provider document gives two different paths:
`/ctx/gw/sabteahval/iws/1.0/getEstelam4` (curl sample, used as the default) and
`/ctx/gw/sabtEstelam/1.0/getEstelam4` (parameter table). Paths are case-sensitive; set `SABTEAHVAL_E4_PATH` to whichever
your provider confirms.

## Code map
| File | Role |
|---|---|
| `GetEstelam4Service` | builds the request, calls the gateway, handles HTTP/connection errors |
| `Estelam4Support` | pure helpers: national-ID checksum, birth-date normalization, response parsing, error mapping |
| `Estelam4Result` | parsed result (never logged) |
| `Estelam4Exception` | carries a safe user message, provider error code and trace id |
