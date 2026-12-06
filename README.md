<div align="center">

# HR Portal

**Summer Internship Project · Mitsu Digital · August 2026**

A Laravel application for submitting, tracking, and reviewing employee leave requests.

[Workflow](#application-workflow) · [Database](#database-schema) · [Local setup](#local-setup) · [Testing](#testing)

</div>

## Overview

HR Portal gives employees and HR staff a shared record of leave requests and their outcomes. Employees have a place to submit a request and follow its status. HR staff have a central queue to review requests, record decisions, and see who submitted each request. The project focuses on the leave-request workflow.

### Main features

| Area | Functionality |
| --- | --- |
| Employee dashboard | Shows the signed-in employee’s recent requests and pending, approved, and rejected counts. |
| Leave submission | Takes a holiday or day-off request, a start and end date, and an optional reason. The server validates the date order and limits reasons to 1,000 characters. |
| Request tracking | Employees see their own request statuses on the dashboard. The separate request-history template is currently empty. |
| HR dashboard | Lists requests across employees with requester and reviewer information, status totals, and an employee count. |
| HR decisions | Records approval or rejection, reviewer, and review time. Rejection can include a comment of up to 1,000 characters. |
| Account settings | Includes profile and appearance settings, password management, two-factor authentication with recovery codes, and passkey enrollment and sign-in. |

## Application workflow

```mermaid
flowchart LR
    E["Employee"] --> F["Submit leave type, dates and optional reason"]
    F --> V["Laravel validates the form"]
    V --> P["Save request as pending"]
    P --> H["HR dashboard"]
    H --> D{"HR decision"}
    D --> A["Approved"]
    D --> R["Rejected with optional comment"]
    A --> T["Employee sees status on the dashboard"]
    R --> T
```

### Roles and permissions

| Role | Access |
| --- | --- |
| Guest | Landing page and Fortify’s enabled registration, sign-in, and password recovery flows. |
| Employee (`employee`) | Own dashboard and leave submission form. |
| HR (`hr`) | HR dashboard with all requests. Can approve or reject requests. The general dashboard redirects HR to its own dashboard. |

Registration creates an employee by default. HR accounts are assigned through trusted local administration. The role middleware enforces exact role matches, and employee queries use the signed-in user's Eloquent relationship to scope results.

Fortify uses Laravel’s session-based web guard. Browser forms use CSRF protection. Fortify’s verification feature is configured, and some routes declare `verified`, but the current `User` model does not implement Laravel’s `MustVerifyEmail` contract. Email verification is therefore **not enforced as an access requirement** in this build.

### UI previews

After creating two local demo accounts, sign in as an employee to open **Employee Dashboard** and **Request Leave**. After submission, return to `/dashboard` to see the new request. The submit handler redirects to `/leave`, whose template is empty in the current source. Sign in as HR to see **HR Dashboard** and the review controls.

Both screenshots use fictional demo records.

| Employee dashboard | HR dashboard |
| --- | --- |
| [![Employee dashboard with three requests and status counts](docs/screenshots/employee-dashboard.png)](docs/screenshots/employee-dashboard.png) | [![HR dashboard with the leave queue and review controls](docs/screenshots/hr-dashboard.png)](docs/screenshots/hr-dashboard.png) |

## Technology and architecture

| Layer | Technology |
| --- | --- |
| Application | PHP, Laravel 13, Eloquent ORM |
| Authentication | Laravel Fortify with session authentication, two-factor authentication, and passkeys |
| Presentation | Blade for the HR and leave screens, Livewire 4 and Flux UI 2 for the starter-kit interface and settings, Tailwind CSS 4 for styling |
| Data | SQLite for local development and in-memory SQLite in tests |
| Build and QA | Composer, Node.js, npm, Vite 8, Pest, Laravel Pint, Larastan/PHPStan |

This is a single Laravel application. Web routes delegate leave operations to controllers after authentication and role checks. Eloquent handles reads and writes, and controllers render Blade views or redirect back with validation or success messages. Fortify manages authentication, and Livewire components handle account settings.

```text
app/
  Http/Controllers/       Employee and HR workflows
  Http/Middleware/        Employee and HR role checks
  Models/                 User and LeaveRequest
  Actions/Fortify/        Registration and password-reset actions
  Livewire/Settings/      Profile, appearance, and security settings
config/                   Authentication, database, mail, and session configuration
database/migrations/      Domain and Laravel support tables
resources/
  views/                  Blade screens, layouts, and Livewire templates
  css/ and js/            Vite entry points, including passkey JavaScript
routes/                   Web, account settings, and console routes
tests/                    Pest feature and unit tests
.github/workflows/        GitHub Actions test workflow
```

## Database schema

The diagram shows the main leave and authentication entities. The same `users` table stores employees, HR reviewers, and passkey owners.

```mermaid
erDiagram
    USERS ||--o{ LEAVE_REQUESTS : submits
    USERS o|--o{ LEAVE_REQUESTS : reviews
    USERS ||--o{ PASSKEYS : owns

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string role "defaults to employee"
        text two_factor_secret
        text two_factor_recovery_codes
        timestamp two_factor_confirmed_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    LEAVE_REQUESTS {
        bigint id PK
        bigint user_id FK
        string type "holiday or day_off"
        date start_date
        date end_date
        text reason "optional"
        string status "defaults to pending"
        bigint reviewed_by FK "nullable"
        text hr_comment "optional"
        timestamp reviewed_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PASSKEYS {
        bigint id PK
        bigint user_id FK
        string name
        string credential_id UK
        json credential
        timestamp last_used_at
        timestamp created_at
        timestamp updated_at
    }
```

Each leave request belongs to one employee and can have one reviewer. Deleting the requester cascades to their own requests. Deleting a reviewer clears `reviewed_by` on requests they reviewed. Laravel’s other migrations create password reset tokens, sessions, cache and locks, jobs, batches, and failed jobs.

## Local setup

### Requirements

- PHP **8.4.1 or later** for the full development dependency set, including PHPUnit. The CI workflow uses PHP 8.5.
- Composer 2 and the PHP extensions required by the lockfile, including PDO with SQLite support for local use.
- Node.js **22.12 or later** and npm. The lockfile includes Vite 8 and concurrently 10.

Clone the project and run the setup commands:

```bash
git clone https://github.com/kvl5y73/hr-portal.git
cd hr-portal
```

From the project root:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
npm run build
php artisan serve --host=localhost
```

Open [http://localhost:8000](http://localhost:8000). Run `npm run dev` in a second terminal for frontend hot reload, or rerun `npm run build` after asset changes.

### Environment configuration

The repository’s [environment template](.env.example) configures SQLite, database-backed sessions, cache and queue, and a log mailer for local development.

| Setting | Local value or action |
| --- | --- |
| `APP_KEY` | Generate with `php artisan key:generate`. |
| `APP_URL` | `http://localhost:8000`. Use the same hostname in your browser, especially for passkeys. |
| `DB_CONNECTION` | `sqlite`. Laravel uses `database/database.sqlite` when `DB_DATABASE` is unset. |
| `MAIL_MAILER` | `log`. Inspect local logs for password-reset messages, or configure SMTP for delivery. |

Keep `.env`, the populated SQLite database, logs, and any employee data out of version control. Use a fresh database and fictional accounts for presentations.

### Create local demo accounts

Register a fictional employee and a second account for HR from the application. Promote only the second account against your **local demo database**:

```bash
php artisan tinker
```

```php
$hr = App\Models\User::where('email', 'hr@example.test')->firstOrFail();
$hr->role = 'hr';
$hr->save();
```

Replace `hr@example.test` with the address used for the second registration. Sign in separately as the employee and HR to walk through the workflow. The optional default seeder creates a sample user but does not assign an HR role.

## Web endpoints

The project implements session-based web routes for the leave workflow. It has no dedicated REST API for leave requests. The passkey discovery endpoint returns JSON for account-security integration.

| Method | Path | Access and purpose |
| --- | --- | --- |
| GET | `/` | Public landing page. |
| GET | `/dashboard` | Signed-in dashboard, with a redirect for HR. |
| GET | `/leave` | Employee-only route that loads the user’s requests; its current Blade template is empty. |
| GET | `/leave/create` | Employee request form. |
| POST | `/leave` | Employee submits a request. Fields are `type`, `start_date`, `end_date`, and optional `reason`. |
| GET | `/hr/dashboard` | HR queue and totals. |
| PATCH | `/hr/leave/{leaveRequest}/approve` | HR records an approval. |
| PATCH | `/hr/leave/{leaveRequest}/reject` | HR records a rejection with optional `hr_comment`. |
| GET | `/.well-known/passkey-endpoints` | Public discovery of passkey enrollment and management URLs. |

Run `php artisan route:list` for the full route list, including Fortify, Livewire, and account settings.

## Testing

Build the frontend before running feature tests so Blade can load the Vite manifest.

```bash
npm run build
php artisan test
composer lint:check
composer types:check
```

Pest uses an in-memory SQLite database. The existing suite covers authentication, dashboards, and account settings. The leave workflow is a useful separate manual check:

1. Submit a valid request as an employee, then open `/dashboard` and verify that it appears as pending.
2. Verify that a second employee sees only their own requests on the dashboard and is denied access to the HR dashboard.
3. Review the request as HR, then return as the requester and check the updated status on the employee dashboard. Review comments are visible on the HR dashboard.

## Future improvements

- Complete the employee leave-history screen and display HR comments there.
- Add automated tests for leave validation, ownership, role restrictions, and decisions.
- Enforce valid review transitions on the server. The dashboard hides actions on decided requests, while the current controller accepts a new decision.
- Complete email-verification enforcement if required for deployment.
- Add pagination to the HR queue and consider notifications and an audit history for decisions.

## Project information

**Ahmed Moutii Kalkhi** · Summer Internship Project at **Mitsu Digital**, August 2026. Built on the Laravel Livewire starter kit.

[Developer portfolio source](https://github.com/kvl5y73/portfolio)
