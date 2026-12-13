# QueueFlow – Multi-Company Digital Queue Management

QueueFlow is a multi-tenant digital queue management system built with Core PHP, MySQL, HTML5, CSS3 and JavaScript.

## 1. Requirements

- PHP 8.1 or newer
- MySQL 8.0 or newer
- Apache through XAMPP, WAMP or LAMP
- PDO and PDO MySQL PHP extensions

## 2. XAMPP installation

The current project folder is:

```text
C:\xampp\htdocs\HackInnovate-Eklavya
```

For a local XAMPP installation:

1. Start Apache and MySQL.
2. Open `http://localhost/phpmyadmin/`.
3. For a fresh database, import `database/queueflow_database.sql`.
4. For an existing older database, import `database/upgrade_v2.sql` and then `database/upgrade_superadmin_contacts.sql` if the Super Admin profile fields are not already present.
5. Verify database settings in `config/database.php`.
6. Open `http://localhost/HackInnovate-Eklavya/`.

If the project is deployed under a different folder or domain, update the absolute `/HackInnovate-Eklavya/` links in the PHP files or use a project-level base URL helper.

## 3. Demo accounts

The seeded demo password is:

```text
QueueFlow@123
```

| Role          | Email                       |
| ------------- | --------------------------- |
| Super Admin   | `superadmin@queueflow.test` |
| Company Admin | `admin@demoservice.test`    |
| Staff         | `staff1@demoservice.test`   |
| Staff         | `staff2@demoservice.test`   |
| Staff         | `staff3@demoservice.test`   |

To reset every seeded demo account password from the terminal:

```powershell
cd C:\xampp\htdocs\HackInnovate-Eklavya
php tools/reset_demo_password.php
```

To use another demo password:

```powershell
$env:QUEUEFLOW_DEMO_PASSWORD="YourStrongPassword"
php tools/reset_demo_password.php
Remove-Item Env:QUEUEFLOW_DEMO_PASSWORD
```

`reset_demo_password.php` is CLI-only and protected from web access.

## 4. Main features

### Super Admin

- Platform dashboard and live company totals
- Create, edit, activate, suspend, soft-delete, restore and permanently purge companies
- Manage primary Company Admin accounts
- Edit the Super Admin profile
- Set profile photo, full name, username, email and phone number
- Change the Super Admin password securely
- View and manage website contact messages
- Search messages and filter by status
- Mark messages as Read or Replied
- View complete message details
- Delete messages with confirmation
- Logout confirmation modal

### Company Admin

- Company dashboard and daily statistics
- Manage departments and counters
- Create and manage staff accounts
- Assign staff to departments and counters
- Reorder and update queue entries
- View reports
- Configure token prefix, average service time and public registration

### Staff

- Counter-specific workspace
- View active tokens
- Call the next pending token
- Start service
- Complete, skip or mark no-show
- Prevent calling another token while a customer is active

### Public customer

- Register without creating an account
- Select an active company and department
- Enter customer details and a 10-digit Indian mobile number
- Receive an automatically assigned counter
- Generate a printable receipt
- Copy only the generated token number
- Track queue position and estimated waiting time
- View live status updates

## 5. Contact form

The contact form:

- Saves submissions in the existing `contact_messages` table
- Keeps `+91` as a fixed country code
- Accepts exactly 10 numeric digits after `+91`
- Removes invalid characters in the browser
- Rejects invalid phone numbers on the server
- Saves the phone number with the `+91` prefix
- Allows an empty phone number

Example saved phone number:

```text
+919876543210
```

Existing contact records remain visible in the Super Admin Contact Messages section without migration or data deletion.

## 6. Responsive and mobile behaviour

The shared stylesheet includes responsive layouts for:

- Desktop and laptop screens
- Tablets
- Mobile phones
- Public registration and tracking pages
- Super Admin, Company Admin and Staff panels
- Tables, forms, cards and navigation

Authenticated mobile navigation supports:

- Menu open button
- Sidebar close button
- Outside backdrop tap
- Navigation-link auto-close
- Escape key close
- Logout confirmation modal

## 7. Queue behavior

- Active workload includes `pending`, `called` and `serving` tokens.
- Counter assignment chooses the active counter with the lowest workload.
- Queue position includes pending and called customers.
- Completed, skipped, cancelled and no-show tokens do not occupy active queue positions.
- Department locking prevents duplicate sequence numbers during simultaneous registrations.
- Token generation format is `<prefix>-<company-id>-<YYMMDD>-<sequence>`.
- The receipt copy button copies only the generated token number.

## 8. Database migrations

The existing `contact_messages` table is reused.

For Super Admin profile fields, run:

```text
database/upgrade_superadmin_contacts.sql
```

This migration adds:

- `super_admins.username`
- `super_admins.mobile`
- `super_admins.avatar_path`

It preserves existing user and contact records.

## 9. Security

- PDO prepared statements
- Password hashing with `password_hash()`
- Password verification with `password_verify()`
- Session ID regeneration after login
- HttpOnly and SameSite session cookies
- CSRF protection on state-changing forms
- Super Admin, Company Admin and Staff route protection
- Company-scoped operational queries
- Active company and account status checks
- Uploaded profile photo type and size validation
- Backend contact phone, email and message validation
- Basic security response headers
- Apache directory-listing protection
- Config, database, includes and tools access restrictions

## 10. Project structure

```text
HackInnovate-Eklavya/
├── admin/
├── api/
├── assets/
│   ├── css/
│   ├── favicon.svg
│   └── uploads/
├── config/
├── database/
├── includes/
├── public/
├── staff/
├── superadmin/
└── tools/
```

## 11. Production notes

Before public deployment:

- Enable HTTPS
- Replace demo credentials
- Use secure database credentials
- Configure backups
- Add rate limiting
- Configure logging and monitoring
- Configure email or WhatsApp providers if required
- Test queue concurrency under real load
- Remove or protect demo reset scripts

The PDF receipt uses the browser Print or Save as PDF feature. No server-side PDF file is generated.

## 12. WhatsApp notification configuration

Creating a company can record a WhatsApp notification for `+91 8239727105`. Live delivery requires:

- `QUEUEFLOW_WA_ACCESS_TOKEN`
- `QUEUEFLOW_WA_PHONE_NUMBER_ID`
- `QUEUEFLOW_WA_TEMPLATE_NAME` (default: `queueflow_company_registered`)
- `QUEUEFLOW_WA_TEMPLATE_LANGUAGE` (default: `en_US`)
