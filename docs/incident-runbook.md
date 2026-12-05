# Incident runbook: local database outage (Laboratory 10)
Service: laravel-request-system (private local copy, fictional data only). Written before the fault is introduced.

| Step | Action | Owner |
|---|---|---|
| Detection | `check_health.sh` alerts after 2 consecutive readiness failures (HTTP 503 or timeout). Record alert time = incident start. | Driver (John Lloyd) |
| Triage | Compare `/health/live` (200 = app process up) with `/health/ready` (503 = database unreachable). Check `storage/logs/laravel.log` and the `DB_PORT` value (never print the password). | Driver |
| Containment | Notify partner, suspend all test writes (no new requests or status updates). | Reviewer (Raydan Tagub) |
| Recovery | Restore the saved original `DB_PORT` in the local `.env`, run `php artisan config:clear`, restart `php artisan serve` if needed. | Driver |
| Communication | Message the partner at detection, at containment and at recovery with time and status. | Reviewer |
| Evidence preservation | Save sanitized checker output and log excerpts (no `.env`, passwords or keys). | Reviewer |
| Verification | `/health/ready` returns HTTP 200 on two consecutive checks; student login, create and reopen a request, admin status update and student restriction all pass; MON LAB-10 record still present. | Reviewer |

Expected recovery: restore the saved `DB_PORT`, clear config cache, restart, verify readiness.
