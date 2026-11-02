# Inter City Transport (CS619 Final Project)

A plain PHP + MySQL booking site with three areas:

- **Passengers** (`/`): browse vehicles and routes, book seats, file complaints, register vehicle ownership.
- **Admin** (`/admin`): manage users, bookings, complaints and reports.
- **Drivers** (`/driver`): manage their vehicles, categories and assigned bookings.

## Run locally (XAMPP)

1. Start **MySQL** in XAMPP.
2. Create a database named `inter_city` and import `inter_city.sql`:
   ```bash
   C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE inter_city"
   C:\xampp\mysql\bin\mysql.exe -uroot inter_city < inter_city.sql
   ```
3. Start the site:
   ```bash
   C:\xampp\php\php.exe -S 127.0.0.1:8080
   ```
   or copy the folder into `C:\xampp\htdocs\` and open http://localhost/final/.

Database settings default to XAMPP (`root`, no password). To change them, copy
`config.local.example.php` to `config.local.php` (git-ignored) or set the
`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` environment variables.

## Sample logins (from `inter_city.sql`)

| Area | Email | Password |
| --- | --- | --- |
| Admin | admin@admin.com | 12345 |
| Driver | ali@gmail.com | 12345 |
| Passenger | Ahmad@gmail.com | 12345 |

Change these before putting the site online.

## Fixes made in Nov 2026

- **Login protection:** admin and driver pages could be opened without logging in. Every page in
  `admin/` and `driver/` now requires the matching login (see `admin/connection.php`, `driver/connection.php`).
- **Separate roles:** a passenger login no longer counts as an admin or driver login (`$_SESSION['role']`).
- **SQL injection:** all form and URL input is escaped centrally in `config.php` before any page uses it.
- **Passenger login** now shows "incorrect" for a wrong password, and the admin login no longer reads the
  name from a row count.
- **Complaints:** "Approve" pointed at a missing `db.php` and a non-existent `complains` table. It now
  updates `feed_back`.
- Logout clears the whole session. PHP warnings are hidden from visitors (set `APP_DEBUG` to show them).

## Known limits

Passwords are stored in plain text, as in the original project. Moving to `password_hash()` needs
the registration and login pages updated together.
