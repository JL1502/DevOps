## ESTABLISH THE LARAVEL PROJECT AND MAP ITS DEVOPS WORKFLOW
## Project Description

This project is a Laravel-based web application developed as part of Laboratory 1. It demonstrates the basic setup of a Laravel project, MySQL database integration, Git version control, and GitHub repository management. The project also serves as a practical introduction to establishing a simple DevOps workflow for web application development.

John Lloyd E. Escultura, Raydan Tagub
BSIT 4-3

## Software Requirements

* **PHP** 8.2 or later
* **Composer** – PHP dependency manager
* **Laravel** – Web application framework
* **MySQL** – Database management system
* **phpMyAdmin** – Database administration tool
* **Git** – Version control system
* **GitHub** – Remote repository hosting
* **Node.js and npm** – For Laravel frontend asset management
* **Web Browser** – Google Chrome, Microsoft Edge, or Mozilla Firefox
* **Visual Studio Code** – Recommended code editor

## Laravel Installation Instructions

1. Install PHP, Composer, MySQL, Git, and Node.js/npm on the computer.
2. Create a new Laravel project using Composer:

   ```bash
   composer create-project laravel/laravel laravel-request-system
   ```
3. Navigate to the project directory:

   ```bash
   cd laravel-request-system
   ```
4. Copy `.env.example` to `.env`:

   ```bash
   cp .env.example .env
   ```

   On Windows:

   ```cmd
   copy .env.example .env
   ```
5. Generate the Laravel application key:

   ```bash
   php artisan key:generate
   ```
6. Create a MySQL database named:

   ```text
   laravel_request_system_db
   ```
7. Configure the database settings in the `.env` file:

   ```env
   DB_DATABASE=laravel_request_system_db
   DB_USERNAME=your_database_username
   DB_PASSWORD=your_database_password
   ```
8. Run the database migrations:

   ```bash
   php artisan migrate
   ```
9. Start the Laravel development server:

   ```bash
   php artisan serve
   ```
10. Open the application in a web browser:

```text
http://127.0.0.1:8000
```
laravel_request_system_db
## Database Import Instructions

1. Start **MySQL** using XAMPP.
2. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
3. Create a database named:

   ```text
   laravel_request_system_db
   ```
4. Select the `laravel_request_system_db` database.
5. Click the **Import** tab.
6. Select the provided `.sql` database file.
7. Make sure the format is set to **SQL**.
8. Click **Import** to restore the database.
9. Verify that the database tables were successfully created.
10. Configure the Laravel `.env` file with the correct database connection settings.
11. Run the application using:

```bash
php artisan serve
```

## Commands Needed to Run the Project


```bash
cd DevOps
```

Install the PHP dependencies:

```bash
composer install
```

Create the environment file:

```bash
cp .env.example .env
```

For Windows:

```cmd
copy .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

Configure the MySQL database in the `.env` file, then run the migrations:

```bash
php artisan migrate
```

Start the Laravel development server:

```bash
php artisan serve
```

Open the application in a web browser:

```text
http://127.0.0.1:8000
```



## Github Repository link

https://github.com/JL1502/DevOps.git

## PLAN AND IMPLEMENT THE REQUEST DATA MODEL
 
## Project Description
 
This project is a continuation of Laboratory 1, extending the Laravel request-system project with a data model for handling requests. It introduces a `requests` table, a Laravel migration to create it, and verification steps using MySQL and phpMyAdmin. The project demonstrates how to plan a data model through user stories and a data dictionary before implementing it as a reversible Laravel migration.
 
John Lloyd E. Escultura
BSIT 4-3
 
## Software Requirements
 
* **PHP** 8.2 or later
* **Composer** – PHP dependency manager
* **Laravel** – Web application framework
* **MySQL** – Database management system
* **phpMyAdmin** – Database administration tool
* **Git** – Version control system
* **GitHub** – Remote repository hosting
* **Visual Studio Code** – Recommended code editor
## Database Configuration
 
* Database name: `[laravel_request_system_db]`
* The `.env` file contains the local database credentials and is excluded from version control via `.gitignore`. It is never committed or pushed to GitHub.
* Connection can be verified at any time with:
```bash
php artisan migrate:status
```
 
## User Stories
 
**Requester**
 
> As a requester, I want to submit a request with an item name, quantity, and purpose, so that staff can review and approve what I need.
 
* Given valid item name, quantity, and purpose, when the requester submits the form, then a new request is created with status "pending".
* Given a quantity of zero or less, when the requester submits the form, then the system rejects the request and shows a validation error.
**Staff Reviewer**
 
> As a staff reviewer, I want to view all submitted requests with their current status, so that I can decide which ones to approve or reject.
 
* Given at least one request exists, when the reviewer opens the request list, then each request displays its requester name, item name, quantity, and status.
* Given a request with status "pending", when the reviewer changes its status, then the updated status is saved and visible immediately.
**Record Keeper**
 
> As a record keeper, I want every request to store a creation and last-updated timestamp, so that I can track when records were submitted and last changed for auditing.
 
* Given a new request is created, when it is saved, then `created_at` and `updated_at` are automatically recorded.
* Given an existing request is modified, when it is saved again, then `updated_at` changes while `created_at` stays the same.
## Data Dictionary: `requests` Table
 
| Field | Type | Constraint | Purpose |
|---|---|---|---|
| id | bigIncrements | Primary key, auto-increment | Unique request number |
| requester_name | string(100) | Required | Person submitting the request |
| requester_email | string(255) | Required | Contact address |
| item_name | string(150) | Required | Requested item or service |
| quantity | unsignedInteger | Required, must be > 0 | Requested quantity |
| purpose | text | Required | Reason for the request |
| status | string(20) | Default: `pending` | Current request state |
| created_at | timestamp | Auto-set on creation | Creation time |
| updated_at | timestamp | Auto-updated on change | Last update time |
 
## Migration Instructions
 
1. Create the migration file:
```bash
php artisan make:migration create_requests_table
```
 
2. Define the `requests` table inside the migration's `up()` method with all required fields listed above.
3. Define the rollback logic inside the `down()` method using `Schema::dropIfExists('requests')`, so the migration can be safely reversed.
4. Run the migration and confirm it was applied:
```bash
php artisan migrate
php artisan migrate:status
```
 
## Verifying the Table
 
1. Run `php artisan migrate:status` and confirm `create_requests_table` is listed as **Ran**.
2. Open the project database in phpMyAdmin and inspect the `requests` table's **Structure** tab to confirm all nine columns, their types, and the `status` default value match the data dictionary above.
3. Query the table to confirm sample data and the default status behavior:
```sql
SELECT id, requester_name, item_name, quantity, status FROM requests;
```
 
A row inserted without an explicit `status` value should display `pending`, confirming the column's default constraint works as defined in the migration.
 
## Repository Notes
 
* The `.env` file is excluded from version control and must never be committed.
* No database export (`.sql`) files are included in this repository.
* Sample data used for testing is documented in the lab report, not committed to the repository.

## SECURE REQUEST ACCESS THROUGH REVIEWED CHANGES (Laboratory 3)

## Project Description

This laboratory adds authentication, ownership checks, and administrator-only status updates to the request system from Laboratory 2. Access is enforced on the server with a Laravel policy, input is validated on the server, and every change was made on a feature branch and reviewed through a pull request.

## Project Maintainers

* **Driver (implements changes):** [John Lloyd E. Escultura] (@JL1502)
* **Reviewer (inspects and tests changes):** [Raydan Tagub] (@Reyndwen)

Driver and reviewer duties were exchanged during the session. Authors never approve their own pull request.

## File Responsibilities

| Area | Files | Maintainer |
|---|---|---|
| Policy | `app/Policies/ServiceRequestPolicy.php` | JL1502 |
| Controller | `app/Http/Controllers/ServiceRequestController.php` | @JL1502 |
| Validation | `app/Http/Requests/StoreServiceRequestRequest.php`, `app/Http/Requests/UpdateServiceRequestStatusRequest.php` | @JL1502 |
| Model | `app/Models/ServiceRequest.php` | @dJL1502 |
| Routes | `routes/web.php` | @JL1502 |
| Views | `resources/views/requests/` | @Reydwen |
| Tests | `tests/Feature/` | @Reydwen |

Review ownership is also set in `.github/CODEOWNERS`.

## Review Settings

* Branch protection and required pull-request reviews: enabled on main (pull request required, 1 approval).
* If these are unavailable, merging requires recorded peer approval on the pull request from the other maintainer. Accounts and access tokens are never shared.

## Ownership Rules

* Guests are redirected to login and see no request data.
* A student lists and opens only their own requests. Ownership is decided by `user_id`, never by `requester_name` or `requester_email`.
* An administrator can list and view all requests.
* Any authenticated student can create a request.
* Only an administrator can update a request's status.
* Students cannot set `user_id`, `status`, `is_admin`, or `role`. The server sets `user_id`, `requester_name`, and `requester_email` from the signed-in account, and sets the initial status to `pending`.

## Authorization Response

Authorization is enforced on the server with `ServiceRequestPolicy` through `Gate::authorize()` before any protected data is returned or any row is written. Blade `@can` directives only control button visibility.

When a student opens another student's record, or sends a status update they are not allowed to make, the application returns **403 Forbidden**. This was chosen because Laravel's policy system returns it natively, so the response is consistent on every protected route without custom exception handling. The denial response contains no details of the record.

## Route Summary

| Method | URL | Action | Access |
|---|---|---|---|
| GET | `/requests` | List requests | Signed-in users (students see only their own) |
| GET | `/requests/create` | Show the create form | Students |
| POST | `/requests` | Create a request | Students |
| GET | `/requests/{id}` | View one request | Owner or administrator |
| PATCH | `/requests/{id}/status` | Update status | Administrator only |

All routes above are protected by `auth` middleware. Login and registration routes remain available to guests.

## Setup and Migration Steps

1. Complete the Laboratory 1 setup and Laboratory 2 data-model steps above.
2. Authentication scaffolding was added with Laravel Breeze (login, registration, and password hashing):

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

3. Switch to the feature branch:

```bash
git switch feature/lab3-secure-requests
```

4. Run the migrations. Laboratory 3 adds `user_id` to `requests` and `is_admin` to `users`:

```bash
php artisan migrate
php artisan migrate:status
```

5. Create fictional accounts (two students and one administrator) with hashed passwords, for example through `php artisan tinker` or a seeder. The administrator flag is set only through trusted setup, never through a form. Do not commit passwords.
6. Link the Laboratory 2 sample requests to the student accounts through `user_id` without deleting any rows.
7. Start the application:

```bash
php artisan serve
```

## Testing Steps

Use separate browser sessions, or log out between accounts. Run all tests on the local test project.

1. **T01:** While logged out, open `/requests` and `/requests/{id}`. Expect a login redirect and no request data.
2. **T02:** Log in as Student A, then Student B. Each sees only their own requests and can open them.
3. **T03:** Each student opens the other student's record ID directly. Expect 403 and no details.
4. **T04:** Each student sends a status PATCH with a valid session and CSRF token. Expect 403 and an unchanged database status.
5. **T05:** The administrator lists all requests, opens one, and updates its status. Expect the change to be saved.
6. **T06:** Submit quantity `0`, `-1`, a non-integer, or a blank item name. Expect rejection and no new row.
7. **T07:** Submit `user_id`, `status`, `is_admin`, or `role` as a student. Expect rejection with no spoofed values saved.
8. **T08:** Submit text containing `<b>LAB3</b>` and an apostrophe. Expect the markup shown literally and the apostrophe stored safely.
9. **T09:** Send a write with a missing or invalid CSRF token through the live browser or an HTTP request. Expect 419 and an unchanged database. (Automated feature tests normally disable CSRF middleware, so this test is run live.)
10. **T10:** As administrator, submit an invalid status. Expect rejection and an unchanged status.

Verify each denied write by comparing the database values before and after the attempt.

## Security Notes

* Passwords are hashed with Laravel's `Hash` facade.
* `.env` is excluded through `.gitignore`, and `.env.example` contains no real credentials.
* `APP_DEBUG` is `false` in shared or deployed environments, so errors do not reveal SQL details or secrets.
* Queries use Eloquent with an explicit allowlist of validated input. `$request->all()` is not used for inserts or updates.
* Output is escaped with Blade `{{ }}`, and `@csrf` is present on every POST and PATCH form.

## Dependency Audit

* **`composer audit`:** No security vulnerability advisories found.
* **`npm audit`:** 9 vulnerabilities reported (2 moderate, 5 high, 2 critical). The `braces` (high, denial of service through deeply nested patterns) and `postcss-selector-parser` (moderate, CPU exhaustion) findings trace back to `tailwindcss` and its build-time dependencies. The two critical findings are in `shell-quote` (command injection), which comes in through `concurrently`, a development-only helper.
* **`npm audit --omit=dev`:** found 0 vulnerabilities. All reported issues are in development and build-time packages and are not part of the production dependencies.
* The suggested `npm audit fix --force` would install `tailwindcss@4.3.3`, a breaking change, so it was **not** applied.
* **Follow-up:** plan a reviewed dependency update in a separate pull request (a plain `npm audit fix` for `shell-quote`, and a Tailwind CSS upgrade), then rerun `npm audit`, rebuild the assets, and retest the pages. No packages were upgraded without review.

## Exposed Secret Response

If a secret such as a database password or API key is ever committed, it must first be revoked or rotated so the old value is useless. It must then be removed from the repository, and its history must be addressed (for example with `git filter-repo` or BFG Repo-Cleaner, followed by a force push and a fresh clone for collaborators). Deleting the file in a later commit is not enough, because the secret remains in Git history.

## Repository Notes

* The `.env` file is excluded from version control and must never be committed.
* No database export (`.sql`) files are included in this repository.
* Sample data used for testing is documented in the lab reports, not committed to the repository.

---

## Laboratory 4: Running the Request System in Docker

This section adds a reproducible container environment for the Laravel request system. The documentation from Laboratories 1, 2 and 3 above is unchanged.

### Docker requirements
- Docker Desktop (or Docker Engine) with Docker Compose v2: `docker --version`, `docker compose version`
- Git
- A free local port for the web server (default `8080`)
- Docker must be running before any `docker compose` command

### Container diagram

```
Browser --> http://127.0.0.1:8080
              |
        [ web : Nginx, serves public/ only ]
              |  FastCGI, port 9000 (network: appnet)
        [ app : PHP-FPM + Laravel, non-root user ]
              |  MySQL, port 3306 (network: appnet)
        [ db  : MySQL 8.0 ] ---- volume db_data (/var/lib/mysql)
```

### Services

| Service | Purpose | Connects to | Key configuration |
|---|---|---|---|
| web | Serves Laravel through Nginx | app:9000 | Published as `127.0.0.1:8080` only; web root is `public/` |
| app | Runs Laravel with PHP-FPM | db:3306 | Non-root `laravel` user; settings from `.env.container`; starts after db is healthy |
| db | MySQL 8.0 database | Internal network only | No published port; named volume `db_data`; health check |

Base images are version-pinned: `composer:2.8`, `node:20-alpine`, `php:8.3-fpm-alpine`, `nginxinc/nginx-unprivileged:1.27-alpine`, `mysql:8.0`. The Dockerfile is multi-stage: Composer and Node run in separate build stages, and only the installed dependencies and built assets are copied into the final images.

### Environment configuration

Runtime settings live in `.env.container`, which is **never committed** (it is listed in `.gitignore` and `.dockerignore`). Create it from the template and fill in your own values:

```bash
cp .env.container.example .env.container      # Windows PowerShell: copy .env.container.example .env.container
```

Placeholders in `.env.container.example`:

| Variable | Placeholder / value | Notes |
|---|---|---|
| `APP_KEY` | empty | Generate once, see below, then keep it unchanged |
| `DB_HOST` | `db` | Name of the database service |
| `DB_PORT` | `3306` | |
| `DB_DATABASE` / `MYSQL_DATABASE` | `laravel_request_container_db` | Separate from any XAMPP database |
| `DB_USERNAME` / `MYSQL_USER` | `CHANGE_ME_DB_USER` | Must be the same value |
| `DB_PASSWORD` / `MYSQL_PASSWORD` | `CHANGE_ME_DB_PASSWORD` | Must be the same value; use letters and numbers |
| `MYSQL_ROOT_PASSWORD` | `CHANGE_ME_ROOT_PASSWORD` | Different from the app password |

Generate the application key once (it only prints the key; paste it after `APP_KEY=`):

```bash
docker compose build app
docker compose run --rm --no-deps app php artisan key:generate --show
```

MySQL reads the `MYSQL_*` values only when the `db_data` volume is first created. Changing them later does not change an existing database account. Change an existing password with `ALTER USER` instead of deleting the volume.

### Build and startup

```bash
docker compose config --quiet
docker compose up -d --build
docker compose ps
```

Open http://127.0.0.1:8080 (HTTP, not HTTPS).

### Migrations

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
```

Never use `migrate:fresh`, and never use `docker compose down -v`. Create two fictional student accounts and one administrator using the approved setup method (register page, seeder or tinker).

### Health checks

```bash
docker compose ps                      # db and app should show "healthy"
docker compose logs --tail=50 app      # read recent logs; never paste secrets
docker compose logs --tail=50 db
```

- `db` is checked with `mysqladmin ping`; `app` waits until `db` is healthy before it starts.
- `app` is checked by confirming that PHP-FPM is running.

### Persistence testing results

Test record: `CONTAINER-PERSIST-01`.

| Stage | App container ID | Request ID | Details | Result |
|---|---|---|---|---|
| Before replacement | `858464b6958e` | [ID] | [owner, item, quantity, status] | Saved |
| After `up -d --force-recreate --no-deps app` | `7695aa00380f` | [same ID] | [same] | Persisted |
| After `down` then `up -d` | [new ID] | [same ID] | [same] | Persisted |

Commands used:

```bash
docker compose ps -q app
docker compose up -d --force-recreate --no-deps app
docker compose restart web
docker compose down
docker compose up -d
```

Records persist because MySQL stores its data in the named volume `db_data`, which Docker manages separately from any container. Replacing or removing the app or database container does not delete the volume, and the new container mounts the same data.

A volume is not a backup. It is one copy on one disk, so it does not protect against accidental deletion, corrupted or wrongly changed data, or hardware failure. Keep separate, tested database backups.

### Reproduction procedure

A reviewer can reproduce the environment in a clean folder, with its own project name, port and database volume:

```powershell
git clone <repo-url> lab4-repro
cd lab4-repro
git checkout <reviewed commit SHA or feature/lab4-containers>
copy .env.container.example .env.container      # fill in private values
$env:COMPOSE_PROJECT_NAME = "lab4-repro"
$env:WEB_PORT = "8081"
docker compose build app
docker compose run --rm --no-deps app php artisan key:generate --show   # paste into APP_KEY
docker compose up -d --build
docker compose exec app php artisan migrate
```

Then open http://127.0.0.1:8081 and test login and requests. `docker volume ls` should show a separate `lab4-repro_db_data` volume. (On macOS or Linux, use `export COMPOSE_PROJECT_NAME=lab4-repro WEB_PORT=8081`.) Compose does not read these two variables from `.env.container`, so set them in the shell as shown.

### Security notes

- The app runs as a non-root user (`docker compose exec app id`), MySQL has no published port, and the web service is bound to `127.0.0.1` only.
- `.dockerignore` excludes `.env*`, keys, `.git`, `vendor`, `node_modules`, dumps, archives and logs.
- Only `.env.container.example` (placeholders) is committed.

**Why credentials must not be stored inside Docker images:** an image is a set of layers that anyone who receives it can inspect, including through `docker history`. Images are copied, shared and pushed to registries, and a secret baked in at build time stays in the layers even if a later step deletes it. It also cannot be changed without rebuilding. Passing credentials at runtime through `.env.container` keeps them out of the image and out of Git, and lets each environment use its own values.

## Laboratory 8: Controlled Staging Release

Authors: John Lloyd E. Escultura and Raydan Tagub (BSIT 4-3)

### Staging target

Staging runs locally in Docker (Compose project `laravel-staging`) at `http://127.0.0.1:8080`. It has its own MySQL database (`laravel_request_staging_db`) and volume (`staging_db_data`), separate from the development and Laboratory 4 containers. The web service is Nginx; `php artisan serve` is used only for local development.

| File | Purpose |
|---|---|
| `.github/workflows/staging.yml` | CI, image build, and approval gate (`staging` environment) |
| `compose.staging.yaml` | Staging services (web, app, db) |
| `deploy.ps1` | Deploys an approved version by image digest and runs the health check |
| `.env.staging.example` | Placeholders only. The real `.env.staging` is never committed |
| `GET /health` | Reports `status` and the running `version` |

### Release process

1. Tag the commit that is the release (`git tag v1.0.0`, `git push origin v1.0.0`).
2. Run the **Staging release** workflow with the tag. Job `ci` builds assets and runs `php artisan test`; job `build` publishes the app and web images and records the commit SHA and image digests.
3. Job `deploy` waits for approval of the `staging` environment. The approver checks the CI result, the digests, the staging target and the migration plan.
4. After approval, run the command shown in the workflow summary on the staging computer:
   `.\deploy.ps1 -Version <tag> -AppDigest <sha256:...> -WebDigest <sha256:...>` (add `-Migrate` only for a first deployment or an approved schema change).
5. The script pulls the exact digests, starts the stack, prints `migrate:status` and checks that `/health` reports the approved version.

`APP_DEBUG=false` is set in `compose.staging.yaml`. The `APP_KEY` stays in the private `.env.staging` file and is not regenerated between releases.

### Verification (smoke tests, fictional accounts)

1. Health: `/health` returns `status: ok` and the release version.
2. Student login reaches the request page.
3. Student creates an `HDMI adapter` request labeled `STAGE-LIB-08` and reopens it (Request ID 1).
4. Administrator changes the status to an allowed value.
5. Student cannot change the status (`PATCH /requests/{id}/status` returns 403).

### Recovery result

- Approved release: `v1.0.0`, commit `117a27b4c8631ba40538ab69af7ffa791b725202` (workflow run #5).
- Faulty release: `v1.0.1-lab-fault` (commit `11de9079dc6aff7b2917738f03c84e53365339a0`). The request form returned 503, so the request-creation smoke test failed.
- Rollback: the known-good `v1.0.0` artifact was redeployed through the same workflow (run #9). `/health` returned `v1.0.0`, the form worked again, and Request ID 1 was still present.
- Records survived because only the application artifact was replaced. The schema was unchanged and the `staging_db_data` volume was kept (`down -v` was never used).
- A database recovery is a separate procedure: restore a backup taken before the release, check migration status, and rerun the smoke tests. A volume is not a backup.

Pull requests: #10 (staging workflow, deploy script and health check), #11 (build frontend assets in CI).

