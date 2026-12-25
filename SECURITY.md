# Security

## Reporting a vulnerability
Please do not open a public issue. Contact the maintainer privately (GitHub "Report a vulnerability" under the Security tab).

## Production checklist
- `APP_ENV=production`, `APP_DEBUG=false`, HTTPS only; set `SESSION_SECURE_COOKIE=true`, `SESSION_SAME_SITE=lax`.
- Keep all credentials (Bale key, `SABTEAHVAL_*`, DB, `APP_KEY`) in the server `.env`; never in git, JavaScript or chat. Rotate a key if it was ever exposed.
- Back up `APP_KEY`: personal data is encrypted with it and cannot be decrypted without it.
- Use a shared cache/session store (Redis/DB) so rate limits are global, and put the site behind a WAF/CDN with bot protection on `/individual-insurance/otp/*` and `/individual-insurance/inquiry/*`.
- Restrict the admin panel (Filament) with authentication, a policy/role check and, ideally, an IP allow-list or VPN.
- Never log request bodies of the OTP, inquiry or order endpoints (they contain personal data).
- Review `storage/logs` retention; logs contain masked national IDs and provider trace ids only.
