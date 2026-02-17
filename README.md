# Book Reservation System

PHP + MySQL web app that lets users register/login and reserve books. Includes search with filters and pagination, plus a "My Reservations" dashboard.

## Features
- User registration & login (password hashing + verification)
- Search books by title/author/category
- Pagination for search results
- Reserve / cancel reservations (single active reservation per book enforced via DB constraint)
- Flash messages + clean UI

## Tech Stack
- PHP (PDO)
- MySQL
- HTML/CSS
- Minimal JavaScript

## Setup (Local)
1. **Create config**
   - Copy `config.example.php` to `config.local.php`
   - Update DB credentials inside `config.local.php`
   - `config.local.php` is in `.gitignore` (don’t commit it)

2. **Create database & tables**
   - Run `sql/schema.sql`
   - Optionally run `sql/seed.sql` for sample data

3. **Run**
   - Quick test using PHP built-in server:
     ```bash
     php -S localhost:8000
     ```
   - Open: `http://localhost:8000/index.php`

## Project Structure
- `index.php` - search + browse
- `reserve.php` / `cancel_reservation.php` - reservation actions
- `my_reservations.php` - user dashboard
- `partials/` - shared header/footer
- `assets/` - CSS
- `sql/` - schema + seed scripts
