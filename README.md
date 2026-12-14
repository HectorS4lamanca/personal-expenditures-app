# Personal Expenditures – Expense Search App

An Ionic app that searches personal expenses stored in MySQL through a PHP API. Type part of a word (for example `coff`, `book` or `bus`) and matching expenses appear instantly.

Mobile Web Programming (STTGK3013) · Universiti Utara Malaysia

## How it works

```
Ionic app (app/www)  --POST keyword-->  server/search.php  --PDO prepared LIKE query-->  MySQL
                     <---- JSON results ----
```

- The app sends the keyword with `FormData` using `fetch` (POST).
- `search.php` accepts POST only, uses a **PDO prepared statement** with `LIKE %keyword%` on the description, and returns JSON.
- CORS headers let the app call the API from a browser or the Android WebView.

## Database

Table `expenses`: `expense_id`, `expense_date`, `description`, `category`, `amount`, `payment_method`. The schema and sample data are in `database/expenditures_db.sql`.

## Tech stack

Ionic, HTML, CSS, JavaScript (Fetch API), PHP (PDO), MySQL

## Run it yourself (XAMPP)

1. Copy this folder into `C:\xampp\htdocs\personal-expenditures-app`.
2. Start Apache and MySQL, then import `database/expenditures_db.sql` in phpMyAdmin.
3. Open `http://localhost/personal-expenditures-app/app/www/index.html`.

Database settings are at the top of `server/search.php` (XAMPP default: user `root`, no password).
