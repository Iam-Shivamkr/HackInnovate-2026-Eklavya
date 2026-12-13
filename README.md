# QueueFlow – Starter Project

## Stack
HTML5, CSS3, Vanilla JavaScript, Core PHP and MySQL. Three.js enhancement is planned for the hero.

## Included
- Public landing page; users do not log in
- Registration with category/department filtering
- Department-wise serial token generation using a MySQL transaction and row lock
- Printable ticket (browser Print / Save as PDF)
- Queue lookup by token number + registered mobile
- Admin/staff login foundation and starter dashboards
- MySQL schema and sample categories/departments

## XAMPP setup
1. Copy this folder into `C:/xampp/htdocs/`.
2. Start Apache and MySQL.
3. Import `database/queueflow.sql` using phpMyAdmin.
4. Check `config/database.php` (default XAMPP credentials: root / blank password).
5. Open `http://localhost/QueueFlow/`.

## Create first admin
Run: `php -r "echo password_hash('ChangeMe123!', PASSWORD_DEFAULT), PHP_EOL;"`
Copy the generated hash and run this SQL after replacing PASTE_HASH_HERE:
`INSERT INTO admins(name,email,mobile,password_hash) VALUES ('System Admin','admin@example.com','9999999999','PASTE_HASH_HERE');`
Then sign in at `http://localhost/QueueFlow/login.php` with email `admin@example.com` and password `ChangeMe123!`. Change it before any public deployment.

## Not enabled yet
- WhatsApp requires WhatsApp Business Cloud API or another provider and credentials.
- Ticket printing uses the browser's Print / Save as PDF.
- Staff management, queue-control actions, counter assignment, CSRF protection, rate limiting and production hardening are next implementation tasks.
