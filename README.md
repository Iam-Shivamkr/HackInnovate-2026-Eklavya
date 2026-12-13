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

## 3. Main features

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

## 4. Contact form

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

## 5. Responsive and mobile behaviour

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

## 6. Queue behavior

- Active workload includes `pending`, `called` and `serving` tokens.
- Counter assignment chooses the active counter with the lowest workload.
- Queue position includes pending and called customers.
- Completed, skipped, cancelled and no-show tokens do not occupy active queue positions.
- Department locking prevents duplicate sequence numbers during simultaneous registrations.
- Token generation format is `<prefix>-<company-id>-<YYMMDD>-<sequence>`.
- The receipt copy button copies only the generated token number.

## 7. Animation system

The shared animation system adds page entrance reveals, count-up statistics, button/card feedback, input focus states, animated queue status changes and receipt entrance effects without changing PHP form submissions or queue APIs.

Animation assets:

```text
assets/
├── css/
│   ├── animations.css
│   └── three-effects.css
└── js/
    ├── animation-manager.js
    ├── micro-interactions.js
    ├── three-background.js
    ├── three-background-scenes.js
    └── three-queue.js
```

Three.js is dynamically loaded from a pinned CDN release only on pages that contain a marked 3D host: the homepage queue illustration and authenticated dashboard background. If WebGL, the CDN or browser support is unavailable, the existing HTML/CSS UI remains visible. Three.js is not downloaded on other public pages. The animation manager pauses scenes when they are off-screen or the tab is hidden, caps pixel ratio/frame rate on smaller screens, disposes scene resources on page exit and disables motion for `prefers-reduced-motion`.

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

### Authentication and access

- Passwords are stored with `password_hash()` and checked with `password_verify()`.
- Session IDs are regenerated after login; session cookies use HttpOnly and SameSite settings.
- Super Admin, Company Admin and Staff routes check the user's role and account status.
- Operational queries are scoped to the user's company, and inactive companies are rejected.

### Request and data protection

- PDO prepared statements are used for database queries.
- State-changing forms use CSRF protection.
- Uploaded profile photos are checked for allowed type and size.
- Contact phone numbers, email addresses and messages are validated on the server.

### Deployment protections

- Basic security response headers are configured.
- Apache directory listing is disabled, and access to configuration, database, includes and tools paths is restricted.

For production, also enable HTTPS, replace development credentials, secure database access, configure backups and monitoring, and test queue concurrency under expected load. Add rate limiting and configure notification providers as required.

The PDF receipt uses the browser Print or Save as PDF feature; no server-side PDF file is generated.

## 10. WhatsApp notification configuration

Creating a company can record a WhatsApp notification for `+91 8239727105`. Live delivery requires:

- `QUEUEFLOW_WA_ACCESS_TOKEN`
- `QUEUEFLOW_WA_PHONE_NUMBER_ID`
- `QUEUEFLOW_WA_TEMPLATE_NAME` (default: `queueflow_company_registered`)
- `QUEUEFLOW_WA_TEMPLATE_LANGUAGE` (default: `en_US`)
