# Roomwala — Digital Room Booking & Management System

PG / rental room booking website built with **PHP + MySQL + Bootstrap 5** for XAMPP.

## Features

**Tenant side**
- Browse & search rooms (city, type, budget, gender preference)
- Room details with availability checker (check-in / check-out dates)
- Registration, login, profile management
- Online booking with payment method selection and automatic receipt
- My Bookings: view status, print receipt, cancel bookings
- Double-booking prevention (availability checked inside a DB transaction)

**Admin side** (`/admin/`)
- Dashboard with stats and recent bookings
- Manage rooms (add / edit / delete, set status)
- Manage bookings (filter by status, update status, auto-refund on cancel)
- Manage users

## Setup (XAMPP)

1. Copy the `Roomwala` folder into `C:\xampp\htdocs\` (already done).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin → **Import** → choose `database.sql` → Go.
   (Or run: `C:\xampp\mysql\bin\mysql.exe -u root < database.sql`)
4. Open `http://localhost/Roomwala/` in your browser.

## Default Logins

| Role | URL | Username | Password |
|------|-----|----------|----------|
| Admin | `/Roomwala/admin/login.php` | `admin` | `password` |
| Demo user | `/Roomwala/login.php` | `demo@roomwala.com` | `password` |

Change these passwords after first login (admin password is a bcrypt hash of `password`).

## Database Tables

`users`, `rooms`, `bookings`, `payments`, `admin` — see `database.sql`.

## Notes

- Payments are simulated (marked paid on booking confirmation with a generated transaction ref). Swap in a real gateway (Razorpay/Stripe) in `book.php` for production.
- Room images fall back to a placeholder if a file is missing — put images in `assets/img/` or update the `image` path per room.
