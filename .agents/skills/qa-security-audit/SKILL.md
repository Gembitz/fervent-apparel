---
name: qa-security-audit
description: >-
  Audits Laravel e-commerce web applications for OWASP Top 10 vulnerabilities,
  authentication and RBAC bypasses, IDOR, client-side price/logic tampering,
  Blade XSS, OAuth/email verification flaws, file upload risks, mass assignment,
  and production hardening gaps before public deployment.
---

# QA Security Audit (Laravel E-Commerce)

Use this skill whenever performing pre-deployment security QA on a Laravel web application.

## Audit Checklist

1. **Authentication & Authorization (RBAC)**
   - Inspect every route in `routes/web.php` and `routes/api.php` for missing `auth` / role middleware.
   - Verify public registration cannot escalate privileges (`role`, `is_admin`, `poin_reward`, `is_active`).
   - Check inactive/suspended accounts (`is_active = false`) cannot bypass login via OAuth (`GoogleAuthController`), signed email verification links (`verifyEmail`), or existing API tokens.
   - Verify non-admin JSON requests receive `403` (not silent `302` or leaked data) and admin cannot accidentally lock/delete themselves.

2. **IDOR & Multi-Tenant Isolation**
   - Verify every resource lookup (`Pesanan`, `AlamatPengiriman`, `Keranjang`, `Pembayaran`, `DetailPesanan`, `PointTransaction`) scopes queries by `Auth::id()` unless explicitly admin-only.
   - Check fallback queries (e.g., `latest()->first()`) that could leak another user's record when an ID is missing or invalid.

3. **E-Commerce Business Logic & Tampering**
   - Confirm checkout recomputes all item prices, discounts, vouchers, taxes, and shipping costs server-side from authoritative DB records.
   - Check negative quantities, zero/negative prices, negative point adjustments, voucher stacking/minimum-spend bypass, and out-of-stock / concurrent overselling (`lockForUpdate()`).
   - Verify payment webhook signature validation (constant-time `hash_equals`), amount matching (`gross_amount`), and idempotent state transitions (no double stock restore or double point award).

4. **Injection, XSS & File Upload**
   - Grep all Blade views (`resources/views/**/*.blade.php`) for unescaped `{!! ... !!}` or raw `@json(...)` / JS interpolation of user-controlled strings.
   - Audit raw SQL (`DB::raw`, `whereRaw`, `orderByRaw`) for parameterization and injection safety.
   - Audit file upload handlers (`ImageService`, controllers) for MIME/extension validation, size caps, polyglot/SVG risks, and safe storage path handling.
   - Audit Excel/CSV/PDF exports for formula injection (`=`, `+`, `-`, `@`) and XML/HTML escaping.

5. **CSRF, Session, OAuth & Repository Hygiene**
   - Verify CSRF exceptions in `bootstrap/app.php` are minimal (only signed webhooks).
   - Check OAuth callback handling for account-takeover (auto-linking unverified email accounts, inactive user login).
   - Check for exposed dev files, logs, credentials, `.http` scripts, or debug configs (`APP_DEBUG=true`, `php.ini` with `display_errors=On`, `cloudflared.log`).

