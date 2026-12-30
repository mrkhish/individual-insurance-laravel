# Individual Health Insurance — Online Purchase Flow (Laravel)

A Laravel add-on that implements an **online individual health-insurance purchase wizard** (Persian / RTL UI):
phone login with OTP, plan and rate selection, civil-registry identity inquiry, insured details, and the health
self-declaration — with an admin panel (Filament v3) to manage plans, coverages and rates.

> **Status: work in progress.** Steps 0–4 of the wizard have a working backend. Video upload,
> payment, expert review and policy issuance are still UI-only (see [Roadmap](#roadmap)).
> This is an *overlay*, not a full application: copy it into an existing Laravel project.

## Features

| Area | What is implemented |
|---|---|
| **Wizard UI** | Single-page wizard (vanilla JS, no build step), RTL, navy/gold/white theme, demo mode without a server |
| **OTP login** | Code delivered through Bale "Safir" and/or SMS (placeholder), hashed codes, expiry, attempt and daily limits |
| **Catalog** | Plans, coverages, premium rates (age group × franchise) stored in the DB, edited from Filament, importable from Excel |
| **Contract confirmation** | Step 4: every eligibility rule is re-run from the database before the acceptance is stored; the accepted quote expires after 24 h |
| **Sheba ownership check** | Central Bank `CustomerHasShebaId` client: the IBAN must belong to the verified national ID before the order step accepts it |
| **Identity inquiry** | Civil-registry `getEstelam3` client: national ID + birth date → verified name and father name, death/exception checks |
| **Orders (steps 1–3)** | Draft order, insured details, server-side eligibility rules, health self-declaration with blocking rule |
| **Security** | CSRF, throttling, ownership checks on every order, PII encrypted at rest, secrets only in `.env`, PII never logged |

### Known limitations
- Models use `$fillable` instead of `$guarded`: with `$guarded` Laravel inspects the table schema, which fails on some MariaDB versions.

### Business rules enforced on the server
- Age groups: `0-18`, `19-50`, `51-65` (older than 65 is rejected); the selected group must match the age computed from the verified birth date.
- Insured under 18 requires a valid guardian IBAN (Sheba, mod-97 checked).
- BMI above 35 blocks online issuance.
- Any "yes" in the health questionnaire (15 groups, 14 shown per gender) blocks online issuance.
- Identity (names) is taken **only** from the verified inquiry stored in the session, never from client input.

## Requirements
- PHP 8.2+, Laravel 10/11/12, MySQL/MariaDB
- Filament v3 (only for the admin panel), `phpoffice/phpspreadsheet` (only for the Excel import button)

## Repository layout
```
app/
  Console/Commands/SabteahvalTest.php       php artisan sabteahval:test <nid> <birthDate>
  Console/Commands/GsbShebaTest.php         php artisan gsb:sheba-test <nid> <sheba>
  Exceptions/SabteahvalException.php        civil-registry service error
  Filament/SuperAdmin/{Resources,Pages}     admin panel: plans, coverages, rate settings
  Http/Controllers/
    IndividualInsuranceController.php       wizard page + catalog JSON
    OtpController.php                       OTP send / verify
    Individual/NationalIdInquiryController  civil-registry inquiry endpoint
    Individual/OrderController              steps 1–3 (order, insured, health)
  Models/{Insurance,Individual}/            catalog + order models
  Services/
    Insurance/{CatalogService,CatalogImporter,OrderPricing}
    Otp/{OtpService,BaleOtpChannel,SmsOtpChannel}
    Sabteahval/                             getEstelam3 client (base service, payload, result, helpers)
    Gsb/                                    Central Bank Sheba-ownership client (service, helpers)
  Support/Individual/{Jalali,Eligibility}   pure, unit-testable helpers
config/{individual_health,sabteahval,gsb,checkout}.php      health groups, civil-registry settings
config-snippets/                            lines to merge into config/services.php and .env
database/{migrations,seeders}
public/individual-insurance/                app.js, style.css, logo, fonts
resources/views/individual/index.blade.php  wizard view
routes/individual-insurance.php             all routes
tests/                                      dependency-free PHP test scripts
docs/sabteahval.md                          inquiry service notes
docs/gsb-sheba.md                           Sheba ownership check notes
docs/checkout.md                            step 4 notes
```

## Installation
1. **Copy** the folders above into the root of your Laravel project.
2. **Routes** — add to `routes/web.php`:
   ```php
   require __DIR__ . '/individual-insurance.php';
   ```
3. **Config** — merge `config-snippets/services.php.txt` into `config/services.php` and `config-snippets/env.txt` into `.env`.
4. **Database**
   ```bash
   php artisan migrate
   php artisan db:seed --class=InsuranceCatalogSeeder   # optional: sample 1405 rates
   ```
5. **Admin panel (optional)** — register the resources in your Filament panel provider, e.g.
   `->discoverResources(in: app_path('Filament/SuperAdmin/Resources'), for: 'App\\Filament\\SuperAdmin\\Resources')`
   and the same for `Pages`.
6. `php artisan optimize:clear`, then open `/individual-insurance`.

## Configuration
All secrets live in `.env` only (see `config-snippets/env.txt`): Bale Safir key/bot/template, and the `SABTEAHVAL_*`
credentials. The gateway usually answers only whitelisted server IPs — ask your provider to allow the server's outbound IP. Never commit `.env`, never put keys in JavaScript.

## HTTP API
All routes live in the `web` group (session + CSRF). `app.js` sends the `X-XSRF-TOKEN` cookie value automatically.

| Method | Path | Purpose |
|---|---|---|
| POST | `/individual-insurance/otp/send` | send OTP (`mobile`) |
| POST | `/individual-insurance/otp/verify` | verify OTP, starts the authenticated session |
| POST | `/individual-insurance/inquiry/nid` | `{nin, birth_date}` → `{person:{name,family,father_name,gender}}` |
| POST | `/individual-insurance/orders` | step 1: create/update the draft order |
| PUT  | `/individual-insurance/orders/{code}/insured` | step 2: insured details |
| POST | `/individual-insurance/orders/{code}/health` | step 3: health answers |

Birth date is a Jalali date as `YYYYMMDD` (e.g. `13680318`); Persian digits and `1368/03/18` are accepted.

## Local development
- **Run without the catalog DB:** return `view('individual.index', ['catalog' => null])` from the controller — `app.js`
  falls back to its built-in default catalog.
- **OTP without an SMS provider:** until an SMS channel is implemented, configure the Bale channel; no code is ever returned to the browser or logged.
- **Test the inquiry from a terminal:** `php artisan sabteahval:test 0012345678 13680318`

## Tests
Dependency-free scripts for the pure logic (checksum, Jalali conversion, eligibility rules, response parsing):
```bash
php tests/inquiry-pure.php
php tests/order-pure.php
php tests/gsb-pure.php
php tests/checkout-pure.php
```
These cover pure logic only. Migrations, Eloquent models, Filament pages and calls to external providers are **not**
covered by automated tests yet.

## Security notes
- OTP codes are stored as HMAC hashes and are never returned to the client or logged.
- National ID, names, address, IBAN and health answers are encrypted at rest (`encrypted` casts); a keyed hash of the national ID is stored for lookups.
- The inquiry result contains personal data: it is never logged; only a masked national ID and the provider trace id are.
- The identity inquiry is rate limited per IP, per verified mobile (15/day) and on repeated wrong ID/birth-date pairs (5/hour), to prevent enumeration.
- See [SECURITY.md](SECURITY.md) for the production checklist.
- Rotate any API key that has ever been pasted into chat, tickets or source control.

## Roadmap
- [ ] Verify the `deathStatus` values against the provider document (see `docs/sabteahval.md`)
- [ ] Discount code validation (`POST /discount/check`) and code issuance after policy issuance
- [x] IBAN (Sheba) ownership check (see `docs/gsb-sheba.md`)
- [ ] Guardian Sheba ownership check for under-18 insureds (needs the guardian's national ID)
- [x] Step 4: contract confirmation with full server-side re-validation (see `docs/checkout.md`)
- [ ] Step 5: video upload · Step 6: payment (idempotent purchase, cash gateway / installment loan)
- [ ] Expert review cartable (Filament) with 24-hour auto-approval
- [ ] Policy issuance through the insurer's web service (OAuth + `healthContracts`) and status polling
- [ ] SMS provider channel, notification SMS after issuance
- [ ] Feature tests on a real Laravel app (migrations, controllers, Filament)

## Locale and branding
The UI text, validation messages and legal texts are Persian; dates are Jalali; amounts are in rials. The bundled logo
and contract texts belong to the original company — replace them before reusing this project elsewhere.
Third-party service documents (insurer web service, civil registry gateway) are not included.

## License
No license has been chosen yet — add a `LICENSE` file before publishing if you want others to reuse the code.
