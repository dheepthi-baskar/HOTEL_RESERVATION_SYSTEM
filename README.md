# 🏨 Hotel RESERVATION System

A web-based Hotel RESERVATION System built with PHP, MySQL, HTML, CSS, and JavaScript. It supports guest bookings, check-in/check-out, digital room keys, payments, feedback, and an admin dashboard.

---

## Features

- User registration, login, and profile management
- Room browsing and booking
- Check-in / Check-out flow
- Payment processing
- Digital room key generation & verification
- Booking cancellation with refund tracking
- Guest feedback & ratings
- Admin dashboard for managing users, bookings, and reports
- Downloadable reports

---

## Tech Stack

| Layer    | Technology          |
|----------|---------------------|
| Frontend | HTML, CSS, JavaScript |
| Backend  | PHP                 |
| Database | MySQL (via XAMPP)   |
| Server   | Apache (XAMPP)      |

---

## Prerequisites

- [XAMPP](https://www.apachefriends.org/) (PHP 7.4+ & MySQL)
- A modern web browser

---

## Installation

1. **Clone the repository** into your XAMPP `htdocs` folder:
   ```bash
   git clone https://github.com/dheepthi-baskar/HOTEL-RESERVATION-SYSTEM.git.git C:/xampp/htdocs/HMS
   ```

2. **Import the database:**
   - Start XAMPP and open [phpMyAdmin](http://localhost/phpmyadmin)
   - Click **Import** and upload `schema.sql`

3. **Configure the database connection** in `config.php`:
   ```php
   $servername = "localhost";
   $username   = "root";
   $password   = "";          // change if you set a MySQL password
   $dbname     = "user_profiles";
   ```

4. **Run the app:**  
   Open your browser and go to `http://localhost/HMS/home.html`

---

## Project Structure

```
HMS/
├── config.php              # DB connection
├── schema.sql              # Database schema
├── home.html / home.php    # Landing page
├── login.html / login.php  # Authentication
├── room.html               # Room listings
├── payment.html/php        # Payment flow
├── checkin.html/php        # Check-in
├── digital-key.html/php    # Digital room key
├── cancel-booking.php      # Cancellation
├── admin_dashboard.php     # Admin panel
├── user-dashboard.php      # Guest dashboard
├── feedback.html/php       # Feedback form
└── download-report.php     # Report export
```

---

## Database Tables

| Table               | Description                        |
|---------------------|------------------------------------|
| `users`             | Login credentials and roles        |
| `profiles`          | Guest personal details             |
| `bookings`          | Room reservations                  |
| `payments`          | Payment records                    |
| `cancelbookings`    | Cancelled booking records          |
| `emergency_keys`    | Digital room key issuance          |
| `maintenance_access`| Staff room access log              |
| `feedback`          | Guest ratings and comments         |

---

## User Roles

- **Guest** – Browse rooms, book, check-in/out, manage profile
- **Staff** – Maintenance access
- **Admin** – Full dashboard access, reports, user management

---

## Screenshots

> Add screenshots of your UI here.

---

## License

This project is for educational purposes.
