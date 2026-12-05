# Backup and restore procedure (Laboratory 11)
Nonsecret. No passwords, keys or `.env` values appear here. Fictional data only.

## Scope
- **Database:** all tables of the application database (`users`, `requests`, `migrations`, `sessions`, cache and jobs tables).
- **Uploaded files:** none (the application stores no uploads).
- **Protected configuration:** `.env` including `APP_KEY`. Kept outside Git and backed up separately by the owner; never copied into this repository or the report.

## Proposal
- **Schedule:** one full backup per day (02:00), which fits the 24-hour RPO.
- **Retention:** keep 7 daily and 4 weekly backups; delete older ones.
- **Access:** backup files live outside the repository in the owner's protected folder; copy a second encrypted copy to another location.
- **Restore verification:** restore into a separate database, compare table counts and a selected record, then run the application checks.

## Backup (Git Bash, writes paused)
```
mysqldump --single-transaction --quick -u <backup_account> <source_database> > <protected_folder>/lab11_backup.sql
sha256sum <protected_folder>/lab11_backup.sql
tail -n 2 <protected_folder>/lab11_backup.sql    # must show "Dump completed"
```

## Restore (never over the source database)
```
mysql -u <admin_account> -e "CREATE DATABASE lab11_restore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u <restore_account> lab11_restore < <protected_folder>/lab11_backup.sql; echo "exit: $?"
```
Then copy the application, set `DB_DATABASE=lab11_restore` in the copy's private `.env` (keep the same `APP_KEY`), run `php artisan config:clear`, and start it on another port (`php artisan serve --port=8001`).

## Verify
1. Table counts and the selected record match the baseline.
2. Student login and ownership; student cannot open another student's request.
3. Administrator can update a status; a student gets 403.
4. `/health/ready` returns HTTP 200; a new request can be created and reopened.
