# Sheba (IBAN) ownership check — `CustomerHasShebaId`

Central Bank service behind the government services gateway: *does this IBAN belong to the customer with this national ID?*

## Request
`POST {GSB_BASE_URL}/ctx/gw/cbiir/tatbigh/1.0/SayahEstelam/CustomerHasShebaId`

Headers: `USER_KEY`, `bundle-id`, `Content-Type: application/json`, and
`X_Authorization: Basic base64(username:password)` (the pair is issued by the Central Bank, not by the gateway).

Body: `accountOwnerType` (`1` = real Iranian), `nationalId` (10 digits), `legalId` (`"0"` for real persons), `shebaId` (26 chars).

## Reply
`result.data.CustomerHasShebaIdResponse.CustomerHasShebaIdResult` → `ReturnValue` (true = belongs to that person),
`HasError`, `Errors[]` (`ErrorCd`, `ErrorDsc`). Booleans may arrive as the strings `"true"`/`"false"`; the parser accepts both.
The service returns **only a yes/no** — no owner name and no bank name (the bank is derived from the IBAN prefix).

| ErrorCd | Meaning | Handling |
|---|---|---|
| 28, 103, 220 | data does not match / customer not found / Sheba not found | treated as "does not belong to you" (counts as a failed attempt) |
| 11, 30, 40 | bad format / null field / invalid owner type or national ID | "invalid input" |
| 27, 300, other | not allowed to use the service / unknown error | "temporarily unavailable" (503), check credentials |

Gateway (`91xx`/`90xxx`) and provider (`10xxx`) status codes are checked like the other gateway services.

## How it is wired
1. `POST /individual-insurance/inquiry/sheba` (`ShebaInquiryController`) — needs a verified mobile and a national ID that
   passed the civil-registry inquiry in the same session. A positive result is stored in `individual.verified_shebas[nin]`.
2. `PUT /orders/{code}/insured` (`OrderController`) refuses a Sheba that is not stored there for that national ID.
3. Limits: 10 checks/day and 5 mismatches/hour per verified mobile, plus `throttle:10,1` on the route.

## Operational notes
- **Every call consumes the purchased quota** (`pid`): there is deliberately no automatic retry.
- The reply never includes personal data we store; we log only status/error codes, never the national ID, Sheba or body.
- `GSB_ENABLED=false` skips the check on a dev server that has no credentials yet. Never in production.
- Ask the provider whether the gateway needs the server IP whitelisted (same as the civil-registry service).

## Known gap
Under-18 insureds: the Sheba entered in step 2 is checked against the **insured's** national ID. The guardian Sheba from step 1
is only format-checked (mod-97), because the guardian's national ID is not collected. Collect it if the guardian's account must be verified.
