# Instabam

A PHP and MySQL social networking application built for local development with XAMPP, Composer, and phpMyAdmin.

## Technology
- PHP 8.1+
- MySQL / MariaDB
- PDO with prepared statements
- Composer and PHPMailer
- HTML, CSS, and JavaScript

## Local setup
1. Clone the repository into `C:\xampp\htdocs\PHPMailer_Project`.
2. Run `composer install` from the project directory.
3. Copy `config.example.php` to `config.php` and enter your local database and SMTP settings. Never commit `config.php`.
4. Start Apache and MySQL in XAMPP.
5. In phpMyAdmin, import `database/instabam.sql`. The full schema includes email verification tokens and private-account follow requests.
6. Open `http://localhost/PHPMailer_Project/`.

## Updating an existing database
After pulling newer application changes, select the `instabam` database in phpMyAdmin and import `database/migrations/002_follow_requests.sql`. It safely creates any missing email-verification and follow-request tables without deleting existing accounts or posts. Do not drop or recreate your database.

## Included features
- Registration, login, and email verification
- Feed, image posts, likes, saves, and comments
- Profiles, profile editing, public follows, and private follow requests
- Private one-to-one messaging with live message updates and unread activity notifications
- Account dashboard and activity overview

## Security notes
- Keep real credentials in the ignored local `config.php` file.
- Do not commit user uploads, secrets, or production data.
- Use HTTPS and secure cookie settings when deploying outside localhost.
