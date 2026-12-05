# Final operational readiness checklist (Laboratory 11)

| Item | Result | Evidence or note | Owner |
|---|---|---|---|
| Deployment instructions | PASS | Laboratory 8 README section and `docs/backup-restore-procedure.md` | John Lloyd |
| Backup schedule and retention | UNVERIFIED | Proposed daily, 7 daily + 4 weekly; not yet automated | John Lloyd |
| Recovery target RPO 24 h | PASS | Data-loss window 3 min 14 s | Raydan |
| Recovery target RTO 15 min | FAIL | Measured 22 min 0 s | John Lloyd |
| Access controls (application) | PASS | Student 403 on admin update and on another student's record | Raydan |
| Access controls (backup file) | UNVERIFIED | Stored outside Git; file permissions and encryption not verified | John Lloyd |
| Monitoring and alerts | PASS | `monitor/check_health.sh`, alert after 2 failures; readiness 200 on restored app | Raydan |
| Runbook | PASS | `docs/incident-runbook.md`, `docs/backup-restore-procedure.md` | John Lloyd |
| Original database preserved | PASS | `lab10_test` still has 3 requests | Raydan |
| Restored application works | PASS | Admin, student, readiness and create/reopen checks | Raydan |
| Tests, build, migrations | PASS | 27 tests passed; build succeeded; 6 migrations Ran | John Lloyd |

## Unresolved risks
1. RTO exceeded: manual copy of the app and manual checks took 22 min. Owner: John Lloyd. Action: prepare a standby app copy and a restore script.
2. Backups are manual, one copy, unencrypted, same computer. Owner: John Lloyd. Action: schedule daily and keep an encrypted second copy elsewhere.
3. Health routes still depend on the session (backlog L10-1). Owner: John Lloyd.
4. Local MySQL `root` without a password was used. Owner: Raydan. Action: dedicated backup and restore accounts with least privilege.
5. Automated tests do not cover the request and ownership features. Owner: Raydan.
