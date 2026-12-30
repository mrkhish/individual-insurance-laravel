# Step 4: contract confirmation

`POST /individual-insurance/orders/{code}/contract` — body `{ "accepted": true }`

## What the server does
- Checks ownership (the OTP-verified mobile in the session) and that the order is still a draft.
- **Re-runs every eligibility rule from the database** (`CheckoutGuard` → `Eligibility::recheck`): the age group is recomputed from the
  birth date *today*, then BMI, health answers, guardian Sheba and Sheba ownership. A failure names the wizard step to send the customer back to
  (`step` in the JSON error).
- Recomputes the price from the server-side catalog and stores the acceptance: contract version, time and the accepted price.

## Quote validity
- The accepted contract/quote is valid for `CHECKOUT_CONTRACT_HOURS` (24 h, `Eligibility::contractFresh`). Later steps must check it.
- Changing anything in steps 1–3 (plan, insured details, health answers) voids the acceptance (`Order::resetCheckout`).

## Configuration
`config/checkout.php`: `contract_version`, `contract_valid_hours`.

## Not built yet
Step 5 (identity video upload), step 6 (idempotent payment, gateway), expert cartable, policy issuance, resuming a draft order.
