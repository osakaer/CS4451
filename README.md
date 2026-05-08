# SocialNet

A simple social networking web application built with PHP, MySQL, Nginx, and Linux.

**Tech Stack:** PHP 8.x · MySQL 8.x · Nginx · Linux (Ubuntu 22.04 / 24.04)

---

## Requirements

- Linux (Ubuntu 22.04 / 24.04 recommended)
- Nginx
- PHP 8.x with php-fpm and php-mysql
- MySQL 8.x

Install everything at once:

```bash
sudo apt-get update
sudo apt-get install -y nginx php8.3-fpm php8.3-mysql mysql-server
```

> Replace `8.3` with your actual PHP version if different (e.g. `8.1`, `8.2`).
> No additional PHP extensions are required — only standard `pdo_mysql` which is included in `php8.x-mysql`.

---

## Installation

### 1. Import the Database

```bash
mysql -u root -p < db.sql
```

This creates the `socialnet` database and the `account` table with all required columns (`id`, `username`, `fullname`, `password`, `description`).

**Recommended:** create a dedicated database user instead of using root:

```sql
CREATE USER 'socialnet_user'@'127.0.0.1' IDENTIFIED BY 'YourPasswordHere!';
GRANT ALL PRIVILEGES ON socialnet.* TO 'socialnet_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

---

### 2. Copy Application Files

```bash
# Create directories
mkdir -p /var/www/html/socialnet/includes
mkdir -p /var/www/html/admin

# Shared includes
cp includes/db.php      /var/www/html/socialnet/includes/
cp includes/auth.php    /var/www/html/socialnet/includes/
cp includes/menubar.php /var/www/html/socialnet/includes/
cp includes/footer.php  /var/www/html/socialnet/includes/

# Application pages
cp socialnet/signin.php  /var/www/html/socialnet/
cp socialnet/index.php   /var/www/html/socialnet/
cp socialnet/setting.php /var/www/html/socialnet/
cp socialnet/profile.php /var/www/html/socialnet/
cp socialnet/about.php   /var/www/html/socialnet/
cp socialnet/signout.php /var/www/html/socialnet/

# Admin page
cp admin/newuser.php /var/www/html/admin/

# Set correct ownership
sudo chown -R www-data:www-data /var/www/html/socialnet /var/www/html/admin
sudo chmod -R 750 /var/www/html/socialnet /var/www/html/admin
```

---

### 3. Configure Database Credentials

Edit `/var/www/html/socialnet/includes/db.php` and update the constants to match your environment:

```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'socialnet');
define('DB_USER', 'socialnet_user');   // ← change this
define('DB_PASS', 'YourPasswordHere!'); // ← change this
```

---

### 4. Configure Nginx

```bash
sudo cp nginx/socialnet.conf /etc/nginx/sites-available/socialnet
sudo ln -sf /etc/nginx/sites-available/socialnet /etc/nginx/sites-enabled/socialnet
sudo rm -f /etc/nginx/sites-enabled/default
```

Open `/etc/nginx/sites-available/socialnet` and update two lines:

**a) PHP socket** — match your PHP version:
```nginx
fastcgi_pass unix:/run/php/php8.3-fpm.sock;
```

**b) Server name** — your server's IP address or domain:
```nginx
server_name 192.168.1.100;
```

Test and apply:

```bash
sudo nginx -t
sudo systemctl reload nginx
sudo systemctl restart php8.3-fpm
```

---

## Usage

| Page | URL |
|---|---|
| Create a user account | `http://<server>/admin/newuser.php` |
| Sign in | `http://<server>/socialnet/signin.php` |
| Home | `http://<server>/socialnet/index.php` |
| Edit profile description | `http://<server>/socialnet/setting.php` |
| My profile | `http://<server>/socialnet/profile.php` |
| Another user's profile | `http://<server>/socialnet/profile.php?owner=username` |
| About | `http://<server>/socialnet/about.php` |
| Sign out | `http://<server>/socialnet/signout.php` |

---

## File Structure

```
.
├── db.sql                        ← run this to set up the database
├── README.md                     ← this file
├── nginx/
│   └── socialnet.conf            ← Nginx virtual-host configuration
├── includes/                     ← shared PHP files (copied into socialnet/includes/)
│   ├── db.php                    ← database connection (PDO singleton)
│   ├── auth.php                  ← session helpers: require_login(), current_user()
│   ├── menubar.php               ← shared HTML head + navigation bar
│   └── footer.php                ← shared page footer
├── admin/
│   └── newuser.php               ← /admin/newuser.php
└── socialnet/
    ├── signin.php                ← /socialnet/signin.php
    ├── index.php                 ← /socialnet/index.php
    ├── setting.php               ← /socialnet/setting.php
    ├── profile.php               ← /socialnet/profile.php
    ├── about.php                 ← /socialnet/about.php
    └── signout.php               ← /socialnet/signout.php
```

---

## Pages Overview

| Page | URL | Login required |
|---|---|---|
| Admin (create user) | `/admin/newuser.php` | No |
| Sign In | `/socialnet/signin.php` | No — redirects to Home if already logged in |
| Home | `/socialnet/index.php` | **Yes** — redirects to Sign In if not logged in |
| Setting | `/socialnet/setting.php` | **Yes** |
| Profile | `/socialnet/profile.php` | **Yes** |
| About | `/socialnet/about.php` | **Yes** |
| Sign Out | `/socialnet/signout.php` | — destroys session, redirects to Sign In |

---

## Extended Features

The following features are implemented beyond the base requirements:

| Feature | Description |
|---|---|
| **Duplicate username check** | Admin page rejects a username that is already taken |
| **Password confirmation** | Admin page requires the password to be entered twice; mismatch is caught server-side |
| **Username format validation** | Usernames must be 3–50 characters, letters/numbers/underscores only |
| **Session fixation protection** | `session_regenerate_id(true)` is called on every successful login |
| **Full session teardown** | Sign Out expires the browser cookie in addition to destroying the server session |
| **Active menu highlight** | The navigation bar highlights the link for the current page |
| **View Profile button** | Home page shows an explicit "View Profile" button per user for easy navigation |

---

## Security

- Passwords are stored as **bcrypt hashes** using `password_hash()` and verified with `password_verify()`.
- All SQL queries use **PDO prepared statements** — no string interpolation in queries.
- All user-supplied values rendered in HTML are escaped with `htmlspecialchars()`.
- No `mbstring` PHP extension required — only built-in `strtoupper()` and `substr()` are used.
