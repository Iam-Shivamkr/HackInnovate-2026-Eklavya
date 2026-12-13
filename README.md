# QueueFlow – Multi-Company Digital Queue Management

QueueFlow is a multi-tenant queue management web application built with **Core PHP, MySQL, HTML5, CSS3 and Vanilla JavaScript**.

## 1. Requirements
- PHP 8.1 or newer
- MySQL 8.0+
- Apache (XAMPP / WAMP / LAMP)
- PHP extensions: PDO and PDO MySQL

## 2. Install on XAMPP
1. Extract the `QueueFlow` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP.
3. Open `http://localhost/phpmyadmin/`.
4. For a fresh install, import `database/queueflow_database.sql` (includes demo records). If upgrading the previously delivered QueueFlow build, import `database/upgrade_v2.sql` instead of re-importing the full seed.
5. Open `config/database.php` and set your MySQL username/password.
6. Visit `http://localhost/QueueFlow/`.

The app currently uses `/QueueFlow` as its local base path. If you rename the folder or deploy under another path, update the `/QueueFlow` links.

## 3. Demo accounts
- Super Admin: `superadmin@queueflow.test`
- Company Admin: `admin@demoservice.test`
- Staff: `staff1@demoservice.test`
- Additional staff: `staff2@demoservice.test`, `staff3@demoservice.test`

The SQL seed uses the verified demo password `QueueFlow@123`. All seeded Super Admin, Company Admin and Staff accounts use this password.

For convenient local testing, run this one-time CLI helper after importing the SQL:

```bash
php tools/reset_demo_password.php
```

It sets the demo account password to `QueueFlow@123`. To choose another password:

```bash
QUEUEFLOW_DEMO_PASSWORD="YourStrongPassword" php tools/reset_demo_password.php
```

Run this helper from the QueueFlow project folder. It is CLI-only and is denied by `.htaccess` over the web. Change demo credentials before deployment.

## 4. Roles and workflows

### Super Admin
- Login
- Create companies and their first Company Admin account
- View platform totals and all registered companies
- Edit company and primary-admin details
- Activate, deactivate or suspend a company
- Soft-delete companies into the archive, restore them, or permanently delete archived records

### Company Admin
- Company-scoped dashboard and statistics
- Create and activate/deactivate departments
- Create, activate/deactivate/close service counters
- Create staff accounts and assign each staff member to a department and counter
- View queue operations
- Skip or cancel eligible tokens
- Reorder pending tokens within the same counter
- View daily reports
- Configure token prefix, public registration and average service time

### Staff
- Login to their own company workspace
- Work only on their assigned counter
- Call the next pending token
- Start serving, complete, skip or mark no-show
- Cannot call another token while an existing token is called or being served

### Public customer
- No account or login required
- Select an active company and department
- Register name, mobile and optional email
- Get an automatically assigned active counter
- Receive a printable token receipt (browser Print → Save as PDF)
- Track token using token number and mobile number
- See queue position and estimated waiting time refreshed every 10 seconds

## 5. Queue behavior
- Counter assignment selects the active counter with the lowest active workload; last-assigned time breaks ties.
- Active workload counts `pending`, `called` and `serving` tokens.
- Queue position is calculated from active waiting tokens (`pending` and `called`) on the same counter.
- Skipped, cancelled, no-show and completed tokens do not occupy a waiting position.
- Company Admin can move pending tokens up/down within their assigned counter queue.
- Customer registration stores an optional service message and validates exactly 10 Indian mobile digits, then stores the number with the `+91` prefix.
- Company records can be edited, activated/deactivated or suspended. Soft delete archives records without removing related data; permanent deletion is available only from the archived companies screen.
- Contact form submissions are stored in `contact_messages`.
- Queue changes are stored in the token event history.
- Token generation locks the department row while allocating a sequence to avoid duplicate sequence assignment for simultaneous registrations.

## 6. Security included
- PDO prepared statements
- `password_hash()` and `password_verify()`
- Session ID regeneration after login
- HttpOnly and SameSite session cookies
- CSRF tokens on state-changing forms
- Role checks on protected pages
- Company-scoped data access in operational queries
- Re-checks company/account status on each protected request
- Basic security response headers
- No directory listing; config, database, includes and tools folders are denied by Apache `.htaccess`

## 7. Included folders
```text
QueueFlow/
├── admin/             Company Admin panel
├── api/               JSON endpoints
├── assets/             CSS and JavaScript
├── config/             Database configuration
├── database/           SQL schema and demo data
├── includes/           Shared helpers and bootstrap
├── public/             Customer token registration and tracking
├── staff/              Staff panel
├── superadmin/         Platform owner panel
└── tools/              CLI-only demo password reset
```

## 8. Important deployment note
This is a complete local development build, not a security-certified production deployment. Before public hosting, configure HTTPS, secure database credentials, backups, rate limiting, audit monitoring, email/WhatsApp provider credentials, and test concurrency under real load. PDF receipt uses the browser's native Print/Save as PDF flow; a server-side PDF file is not generated automatically.

## 9. Company registration WhatsApp notification
When Super Admin creates a company, QueueFlow records a notification for `+91 8239727105`. Live WhatsApp delivery is optional and requires Meta WhatsApp Cloud API setup:
- `QUEUEFLOW_WA_ACCESS_TOKEN`
- `QUEUEFLOW_WA_PHONE_NUMBER_ID`
- `QUEUEFLOW_WA_TEMPLATE_NAME` (default: `queueflow_company_registered`)
- `QUEUEFLOW_WA_TEMPLATE_LANGUAGE` (default: `en_US`)

Create and approve a WhatsApp message template with three body parameters, in this order: company name, company code and Company Admin email. Configure these environment variables in the PHP/Apache environment. Without credentials the event is logged as skipped; no message is falsely reported as sent.
