## Screenshots
![AVClass Home](assets/avclass-preview.jpg)
![AVClass Class](assets/avclass-inside-class-preview.jpg)

# AVClass Core
Self-hosted school and online-class management starter built with PHP 8.3+, MariaDB, PDO and Twig 3.

## Included in this starter
- Session login with password hashing and CSRF protection
- Admin/teacher/student roles (initial authorization layer)
- Dashboard counts
- Basic course and class creation/listing
- Translation loader with English and Persian starter dictionaries
- Plugin bootstrap contract

## Setup
1. Create a MariaDB database and user.
2. Copy `.env.example` to `.env` and edit credentials.
3. Run `composer install`.
4. Import `database/schema.sql`.
5. Create an admin: `php database/seed-admin.php "Admin" admin@example.com 'ChangeThisPassword!'`.
6. Point the web server document root to `public/`.

For local testing: `php -S 127.0.0.1:8080 -t public`.

This is an early development starter, not a production-ready LMS. Review deployment security, add tests and complete authorization before public production use.
