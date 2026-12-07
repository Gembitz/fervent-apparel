---
name: qa-functional-regression
description: >-
  Executes comprehensive positive, negative, boundary, and state-machine
  functional tests across both SRS-documented features and undocumented/extra
  modules in Laravel applications, verifying cross-DB portability and regression
  safety before release.
---

# QA Functional & Regression Testing

Use this skill to verify that every feature (both SRS and non-SRS) behaves reliably under normal, malformed, and adversarial inputs.

## Procedure

1. **Full Surface Discovery (SRS + Non-SRS)**
   - Enumerate all routes (`web.php`, `api.php`), controllers, models, services, middlewares, and Blade views.
   - Map every controller/route to either an SRS requirement or an "Extra / Non-SRS Feature" so zero endpoints go untested.

2. **Per-Feature Test Matrix (Minimum 5 Cases: Positive + Negative)**
   - For every feature (SRS and Non-SRS), design and execute at least 5 automated tests covering:
     - **Positive**: Happy paths, CRUD lifecycle, valid state transitions, accurate calculations.
     - **Negative**: Missing/invalid fields, boundary values (`0`, `-1`, max length, quota limits), unauthorized/unauthenticated access, invalid state transitions, non-existent IDs (404).
   - Verify UI views actually consume live database records (detect hardcoded dummy arrays or disconnected routes).

3. **Regression & Cross-Platform Verification**
   - Run the project's existing PHPUnit test suite (`php -c php.ini vendor/bin/phpunit`) and analyze every failure/error.
   - Run the dedicated QA audit PHPUnit suite covering all SRS + Non-SRS modules.
   - Check cross-DB SQL portability (`ILIKE` vs `LIKE`, date functions) and Linux PSR-4 case-sensitivity (`git ls-files app/`).

4. **Evidence-Based Reporting**
   - Never assume a bug is fixed from a commit message — re-execute assertions against the running code and record exact HTTP status codes, database mutations, and stack traces.

