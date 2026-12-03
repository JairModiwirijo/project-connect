# Project Connect

Project Connect is a web platform where companies post assignments for students and review the students who apply. Companies manage their profile, publish assignments and accept or reject applicants from one dashboard.

**Live demo:** https://jairmodiwirijo.github.io/project-connect/

| Demo login | |
|---|---|
| Email | `test@example.com` |
| Password | `password` |

The demo logs you in as the sample company *Acme Robotics*. Feel free to click around: everything works, and your changes are saved only in your own browser. The **Reset** button in the corner restores the sample data.

> The live demo is a static version of the site (no server or database), built from the real Blade views with `php tools/build-static-demo.php`. A small script, `tools/static-demo/demo.js`, takes the place of the Laravel back end in the browser.

## Features

- **Company sign-in** with session-based authentication.
- **Assignments:** create, edit and delete assignments, and switch each one between *Draft* and *Published*.
- **Applicants:** see who applied to each assignment, read their motivation and mark them as accepted or rejected.
- **Company profile:** edit the company's name, description, contact details and location, upload a logo and build an image gallery, with a live preview.
- **Company registration:** new companies request an account and wait on a *pending approval* page until they are approved.

## Built with

- **Laravel 13** (PHP 8.3)
- **MySQL** for the database
- **Blade** templates with hand-written CSS and JavaScript

## Run it locally

You need PHP 8.3 or newer, Composer and MySQL.

```bash
git clone https://github.com/JairModiwirijo/project-connect.git
cd project-connect
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database and put its name, user and password in `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Then run:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000 and sign in with the demo login above.
