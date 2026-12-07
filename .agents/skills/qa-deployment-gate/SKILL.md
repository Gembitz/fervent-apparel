---
name: qa-deployment-gate
description: >-
  Evaluates production deployment readiness (GO / NO-GO) for web applications
  by triaging defects by severity, auditing environment configuration, verifying
  database/cache/queue/mail/payment integrations, and enforcing release gates.
---

# QA Deployment Readiness Gate (GO / NO-GO)

Use this skill to produce a formal release-readiness verdict before deploying to public users.

## Severity Classification

- **BLOCKER**: Security vulnerability with direct financial/data breach impact (Auth bypass, Privilege escalation, Price tampering, IDOR), fatal production crash (PSR-4 Linux crash, broken boot), or complete failure of core checkout/auth flow. Any open Blocker = **automatic NO-GO**.
- **CRITICAL**: Major feature broken (HTTP 500), broken API token auth, or data integrity corruption. Any open Critical = **NO-GO**.
- **HIGH**: Significant functional defect (overselling, disconnected dummy UI, SQL crash on search, missing business rule guard). Must fix before public launch.
- **MEDIUM**: Edge-case handling defect (wrong HTTP status code, missing optional validation, dead/static routes, inconsistent JSON error format).
- **LOW / INFO**: Minor UX polish, SRS alignment notes, testability improvements.

## Production Pre-Flight Checklist

1. **Runtime & Filesystem Parity**: Verify PSR-4 class/filename casing (`git ls-files`) for Linux production servers; verify `composer dump-autoload --optimize` and frontend asset build (`public/build`).
2. **Environment Hardening**: `APP_ENV=production`, `APP_DEBUG=false`, strong `DB_PASSWORD`, `SESSION_SECURE_COOKIE=true`, valid `APP_URL` (HTTPS), production payment/mail keys (never sandbox keys in production).
3. **Repository Cleanliness**: No committed debug logs (`*.log`), local `php.ini` with `display_errors=On`, or `.http` test files containing credentials/endpoints exposed publicly.
4. **Release Sign-Off**: Require 100% pass rate on all regression & QA audit suites with zero open Blocker/Critical/High defects for **GO**.

