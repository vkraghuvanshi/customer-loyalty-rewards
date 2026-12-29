# BoxBonus Rewards System

Customer Loyalty Rewards System for a factory that sells physical products in boxes. Customers claim a one-time code printed inside a product box, collect points, and request rewards. Factory administrators create codes and rewards, monitor activity, and update redemption statuses.

## Technology stack
- PHP 8.1+ (server-side application)
- MySQL 8+ or MariaDB (database)
- PDO prepared statements, PHP sessions, `password_hash`, `password_verify`
- HTML5 and CSS (responsive interface)
- Git for version control

## Features
- Customer registration and login
- Hashed passwords and session ID regeneration on login
- One-time product codes; only SHA-256 hashes are stored in the database
- Points ledger and customer balance
- Rewards catalogue and point redemption using database transactions
- Factory dashboard with customer/code/redemption counts
- Admin tools to generate unique codes, add rewards, and update redemption status
- CSRF token checks on POST requests
- Documentation and a manual test plan

## Requirements
- PHP 8.1 or newer with `pdo_mysql` enabled
- MySQL 8+ or compatible MariaDB
- XAMPP, MAMP, or another PHP/MySQL environment

## Setup using XAMPP on Windows
1. Start **Apache** and **MySQL** in XAMPP.
2. Copy this folder to `C:\xampp\htdocs\customer-loyalty-rewards-php`.
3. Open `http://localhost/phpmyadmin`.
4. Import `schema.sql` using the **Import** tab. The script creates the `customer_loyalty` database and tables.
5. Open `config.php`. Set the database host, database name, username, and password for your local MySQL setup. The default assumes `root` with an empty password, common in local XAMPP installations.
6. Visit `http://localhost/customer-loyalty-rewards-php/setup_admin.php` once to create the administrator and three sample rewards.
7. **Immediately delete `setup_admin.php`** after it reports success. Never leave this one-time setup endpoint on a public server.
8. Open `http://localhost/customer-loyalty-rewards-php/`.

## Setup on Ubuntu/Linux
1. Install PHP, MySQL/MariaDB, and the PDO MySQL extension. For example: `sudo apt install php php-mysql mariadb-server`.
2. Start the web server and database service.
3. Put the project inside your web server's document root, such as `/var/www/html/customer-loyalty-rewards-php`.
4. Import `schema.sql` with phpMyAdmin or the MySQL command line, then edit `config.php` with your database settings.
5. Visit `setup_admin.php` once locally, then delete that file.
6. Open the project URL in your browser.

## Demo administrator
- Email: `admin@example.com`
- Password: `ChangeThisAdmin123!`

Change the password after the first login by replacing the demo account password hash through a secure password-management workflow before public use. The current assignment demo does not include a change-password page. Do not use the demo credentials on a public deployment.

## How to use
1. Register a customer account.
2. Log in as admin using the demo account and generate product codes. The codes are shown once after generation, so copy them before leaving the page.
3. Log out and sign in as a customer. Claim one of the generated codes from the dashboard.
4. Browse the rewards catalogue and redeem a reward when the point balance is sufficient.
5. Log back in as admin to approve, fulfill, or reject the redemption.
6. Check customer history and the admin dashboard to see the transaction trail.

## Configuration
`config.php` contains local defaults. Environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` override the defaults. `.env.example` is a template only; PHP does not automatically load it. Never commit actual credentials or API secrets.

## Tests
Follow `TEST_PLAN.md` for the manual test cases. If PHP is installed, run syntax checks from the project directory:

```bash
php -l index.php
php -l config.php
php -l includes/bootstrap.php
php -l setup_admin.php
```

## Important limitations before production
- The setup script must be deleted after use.
- Add rate limiting and account lockout to login and registration endpoints.
- Deploy only over HTTPS, use secure/HttpOnly/SameSite session cookie settings, and set production secrets outside source control.
- Add a password reset and password change workflow.
- Add audit logs for administrator actions and a formal code printing/fulfillment process.
- Product codes reduce casual reuse but cannot prove a physical purchase by themselves. A factory should use tamper-resistant packaging and reconcile codes against production batches.
- The code has not been tested against a live MySQL server in this generated workspace. Run the test plan locally before submission.
