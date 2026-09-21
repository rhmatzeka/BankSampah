# Bank Sampah Migunani Asri Madani

The website for **Bank Sampah Migunani Asri Madani**, a community waste bank. At a waste bank, residents ("customers") drop off sorted recyclable waste, the waste is weighed and priced, and the money is saved to their account like a bank balance. This site handles all of that digitally.

## Features

**For admins**

- Manage **customers** and their accounts
- Record **deposits**: waste type, weight, and value
- Handle **withdrawals** from a customer's balance
- Manage **waste types and prices**
- Publish **news** and environmental tips
- Register other admins

**For customers**

- Sign up and log in
- See their **balance** and **transaction history**
- Read the latest news and current waste prices

## Tech stack

PHP (MVC structure, no framework), MySQL/MariaDB (mysqli), HTML, CSS, JavaScript

## Getting started

You need PHP 8 and MySQL or MariaDB (XAMPP or Laragon works well).

1. Copy the project into your web server folder, for example `htdocs/BankSampah`.
2. Create a database called `db_banksampah` and import `db_banksampah.sql`.
3. Open `config/database.php` and set your database username and password.
4. Visit http://localhost/BankSampah in your browser.

A `Dockerfile` (PHP 8.2 + Apache) is also included if you prefer to run it in a container.

## Project structure

| Path | What it is |
| --- | --- |
| `index.php`, `login.php`, `register.php` | Home, login and sign-up pages |
| `controller/` | Handles requests (customers, deposits, withdrawals, waste types, news, login) |
| `models/` | Database queries |
| `views/` | Admin and customer dashboards and management pages |
| `includes/` | Shared header and footer |
| `config/database.php` | Database connection |
| `USER_GUIDE.md`, `DESIGN_SYSTEM.md` | Notes about the redesigned interface |

## Database tables

`users` (customers), `admin`, `jenis_sampah` (waste types and prices), `setoran` (deposits), `penarikan` (withdrawals), `berita` (news)
