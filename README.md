# 🌍  Travel.com

A full-stack travel booking portal built with PHP, MySQL, HTML, CSS, and JavaScript.

---

## 📁 Project Structure

```
travel_portal/
│
├── index.php                 ← Home page
├── login.php                 ← User login
├── register.php              ← User registration
├── logout.php                ← Session destroy
├── packages.php              ← All packages with filter/search
├── package_details.php       ← Single package view
├── booking_form.php          ← Booking form + confirmation
├── my_bookings.php           ← User's booking history
├── profile.php               ← Edit profile / change password
├── contact.php               ← Enquiry / contact form
│
├── admin/
│   ├── login.php             ← Admin login
│   ├── dashboard.php         ← Stats + recent bookings
│   ├── packages.php          ← Package CRUD (add/edit/deactivate)
│   ├── bookings.php          ← Manage all bookings + status update
│   ├── users.php             ← View/block/delete users
│   ├── categories.php        ← Manage tour categories
│   ├── enquiries.php         ← View & reply to enquiries
│   └── includes/
│       ├── auth_guard.php    ← Admin session protection
│       ├── sidebar.php       ← Admin sidebar nav
│       └── topbar.php        ← Admin top bar
│
├── config/
│   ├── db.php                ← PDO database connection
│   └── schema.sql            ← Full DB schema + sample data
│
├── includes/
│   ├── navbar.php            ← Frontend navigation
│   └── footer.php            ← Frontend footer
│
└── assets/
    ├── css/
    │   ├── style.css         ← Main frontend styles
    │   └── admin.css         ← Admin panel styles
    ├── js/
    │   ├── main.js           ← Frontend JS
    │   └── admin.js          ← Admin JS
    └── images/
        ├── hero-bg.jpg       ← Hero background
        ├── auth-bg.jpg       ← Auth page image
        ├── why-us.jpg        ← Why section image
        └── packages/         ← Package images folder
            └── default.jpg   ← Fallback image
```

---

## ⚙️ Setup Instructions

### 1. Prerequisites
- **PHP** 8.0 or above
- **MySQL** 5.7+ or MariaDB 10.3+
- **Apache** or **Nginx** web server (XAMPP/WAMP/MAMP for local)

### 2. Database Setup
```sql
-- Open phpMyAdmin or MySQL CLI and run:
SOURCE /path/to/travel_portal/config/schema.sql;
```
Or paste the contents of `config/schema.sql` directly into phpMyAdmin's SQL tab.

### 3. Configure Database Connection
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // ← your MySQL username
define('DB_PASS', '');           // ← your MySQL password
define('DB_NAME', 'wanderlust_db');
```

### 4. Place Project in Web Root
- **XAMPP**: Copy folder to `C:/xampp/htdocs/travel_portal/`
- **WAMP**: Copy to `C:/wamp64/www/travel_portal/`
- **Linux**: Copy to `/var/www/html/travel_portal/`

### 5. Add Images
Place images in `assets/images/`:
- `hero-bg.jpg` – landscape/travel hero image (1920×1080)
- `auth-bg.jpg` – side image for login/register (800×1200)
- `why-us.jpg` – portrait image for "Why Us" section
- `assets/images/packages/` – add tour images named as per DB records

A `default.jpg` fallback is loaded if a package image is missing.

### 6. Access the Application
| URL | Description |
|-----|-------------|
| `http://localhost/travel_portal/` | Frontend home |
| `http://localhost/travel_portal/login.php` | User login |
| `http://localhost/travel_portal/register.php` | User register |
| `http://localhost/travel_portal/admin/login.php` | Admin login |
| `http://localhost/travel_portal/admin/dashboard.php` | Admin dashboard |

---

## 🔐 Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@wanderlust.com | password |
| User | priya@example.com | password |

> **Note:** Passwords in the schema are hashed using PHP's `password_hash()`. The demo password is `password`.

---

## ✨ Features Summary

### User Side
- Register / Login / Logout
- Browse & search/filter travel packages
- View detailed package info with gallery
- Book packages (adults + children + date)
- Live price calculator on booking form
- View & cancel own bookings
- Edit profile & change password
- Contact/enquiry form

### Admin Side
- Secure admin login (role-based)
- Dashboard with stats (users, packages, bookings, revenue)
- Package CRUD (add/edit/deactivate + image upload)
- Booking management (approve / confirm / cancel)
- User management (view / block / delete)
- Category management with emoji icons
- Enquiry viewer with mark-as-read and email reply

---

## 🛠 Technologies Used
- **PHP 8** – Server-side logic, sessions, PDO
- **MySQL** – Relational database
- **HTML5 / CSS3** – Semantic markup, CSS variables, Grid, Flexbox
- **JavaScript (Vanilla)** – Scroll effects, form validation, price calculator
- **Google Fonts** – Playfair Display + DM Sans

---

## 📝 Academic Notes
- No real payment gateway is integrated (payment status is managed manually by admin)
- Passwords are securely hashed with `password_hash()` / `password_verify()`
- All user inputs are sanitized via PDO prepared statements (SQL injection prevention)
- XSS prevention via `htmlspecialchars()` throughout

---

*Designed and developed as a college-level full-stack project.*
