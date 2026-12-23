# Instabam

A PHP and MySQL social networking application inspired by modern photo-sharing platforms. Built for local development with XAMPP, Composer, and phpMyAdmin.

## Technology
- PHP 8.1+
- MySQL / MariaDB
- PDO with prepared statements
- Composer
- PHPMailer for transactional email
- HTML, CSS, and JavaScript

## Local setup
1. Clone this repository into your XAMPP `htdocs` directory.
2. From the project directory, run `composer install`.
3. Copy `config.example.php` to `config.php` and fill in your local database and SMTP settings. Never commit `config.php`.
4. Start Apache and MySQL in XAMPP.
5. Create a database named `instabam` in phpMyAdmin and import `database/instabam.sql`.
6. Open the project in your browser, for example `http://localhost/Instabam/`.

## Project status
The repository currently contains the initial application foundation, database schema, and responsive welcome screen. Authentication and social features will be implemented in subsequent phases.

## Security notes
- Keep real credentials in the ignored local `config.php` file.
- Do not commit user uploads, secrets, or production data.
- Use HTTPS and secure cookie settings when deploying outside localhost.
