# SocialNet

A PHP/MySQL social-networking web application.

**Tech Stack:** PHP 8.x · MySQL 8.x · Nginx · Linux (Ubuntu 22.04 / 24.04)

---


## Prerequisites

```bash
apt-get update
apt-get install -y nginx php8.3-fpm php8.3-mysql mysql-server
```

---

## Setup Steps

### Step 1 — Database

```bash
mysql -u root -p < db.sql
```

`db.sql` creates the `socialnet` database with two tables: `account` and `friendship`.

*(Recommended)* Create a dedicated DB user:

```sql
CREATE USER 'socialnet_user'@'127.0.0.1' IDENTIFIED BY 'ChangeMe123!';
GRANT ALL PRIVILEGES ON socialnet.* TO 'socialnet_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Then update `includes/db.php` with those credentials.

---

### Step 2 — Application Files

```bash
# Shared includes
mkdir -p /var/www/html/socialnet/includes
cp includes/db.php      /var/www/html/socialnet/includes/
cp includes/auth.php    /var/www/html/socialnet/includes/
cp includes/menubar.php /var/www/html/socialnet/includes/
cp includes/footer.php  /var/www/html/socialnet/includes/

# Application pages
cp socialnet/signin.php         /var/www/html/socialnet/
cp socialnet/index.php          /var/www/html/socialnet/
cp socialnet/setting.php        /var/www/html/socialnet/
cp socialnet/profile.php        /var/www/html/socialnet/
cp socialnet/friends.php        /var/www/html/socialnet/
cp socialnet/friends_action.php /var/www/html/socialnet/
cp socialnet/about.php          /var/www/html/socialnet/
cp socialnet/signout.php        /var/www/html/socialnet/

# Admin page
mkdir -p /var/www/html/admin
cp admin/newuser.php /var/www/html/admin/

# Permissions
chown -R www-data:www-data /var/www/html/socialnet /var/www/html/admin
chmod -R 750              /var/www/html/socialnet /var/www/html/admin
```

Edit `includes/db.php` and set your DB credentials:

```php
define('DB_USER', 'socialnet_user');
define('DB_PASS', 'ChangeMe123!');
```

---

### Step 3 — Nginx

```bash
cp nginx/socialnet.conf /etc/nginx/sites-available/socialnet
ln -sf /etc/nginx/sites-available/socialnet /etc/nginx/sites-enabled/socialnet
rm -f /etc/nginx/sites-enabled/default
```

Edit `/etc/nginx/sites-available/socialnet`:
- Set `fastcgi_pass` socket to match your PHP version
- Set `server_name` to your IP or domain

```bash
nginx -t && systemctl reload nginx && systemctl restart php8.2-fpm
```

---

### Step 4 — First Use

| Action | URL |
|---|---|
| Create user | `http://<server>/admin/newuser.php` |
| Sign in | `http://<server>/socialnet/signin.php` |
| Home | `http://<server>/socialnet/index.php` |
| Settings | `http://<server>/socialnet/setting.php` |
| Profile | `http://<server>/socialnet/profile.php` |
| Friends | `http://<server>/socialnet/friends.php` |
| About | `http://<server>/socialnet/about.php` |

---

## Repository Structure

```
.
├── db.sql                         ← creates socialnet DB + account + friendship tables
├── README.md
├── nginx/
│   └── socialnet.conf
├── includes/
│   ├── db.php                     ← PDO connection singleton
│   ├── auth.php                   ← require_login(), current_user(), get_friendship(), count_pending_requests()
│   ├── menubar.php                ← shared nav (with Friends badge)
│   └── footer.php
├── admin/
│   └── newuser.php                ← /admin/newuser.php
└── socialnet/
    ├── signin.php
    ├── index.php                  ← Home (shows friend status per user)
    ├── setting.php
    ├── profile.php                ← Profile (with friend button)
    ├── friends.php                ← /socialnet/friends.php  ← NEW
    ├── friends_action.php         ← POST handler for friend actions ← NEW
    ├── about.php
    └── signout.php
```

---


## Security Notes

- Passwords stored as **bcrypt hashes** via `password_hash()` / `password_verify()`.
- All DB queries use **PDO prepared statements**.
- All HTML output escaped with `htmlspecialchars()`.
- `friends_action.php` rejects non-POST requests and whitelists the redirect URL.
- All friendship mutations verify ownership before applying (e.g. can only accept requests addressed to you).
- No `mbstring` extension required.

