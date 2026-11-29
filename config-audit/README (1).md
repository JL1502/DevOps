# Configuration audit (Laboratory 9)

- `baseline.example` - nonsecret approved settings (declarative baseline).
- `audit.php` - imperative checks. Prints `<check> PASS|FAIL|UNVERIFIED`; exit code 1 if a required check fails.
  It reports only whether APP_KEY exists, never its value.

Run inside the staging app container (see report for exact commands).
Checks that cannot be seen from the app container (document root, database scope, exposed services) are
reported UNVERIFIED and are verified by hand in the checklist.

Never commit `.env.staging`, keys, tokens, database exports or `bootstrap/cache/config.php`.
