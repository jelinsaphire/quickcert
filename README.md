# 🏢 CompanyOS — Company Management System

## Tech Stack
- **Frontend**: Pure HTML + CSS + JavaScript (no framework)
- **Backend**: PHP 8.x
- **Database**: MySQL / MariaDB
- **Server**: Apache/Nginx with PHP support (XAMPP / WAMP / cPanel)

---

## 📁 File Structure
```
company-app/
├── index.php          ← Main app (frontend + login page)
├── config.php         ← Database configuration
├── database.sql       ← Database setup SQL
├── api/
│   └── handler.php    ← All API endpoints
└── README.md
```

---

## 🚀 Setup Instructions

### Step 1: Database Setup
1. Open **phpMyAdmin** (or MySQL client)
2. Run the contents of `database.sql`
3. This creates the `company_mgmt` database with all tables

### Step 2: Configure Database
Edit `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'company_mgmt');
define('DB_USER', 'root');       // ← Your MySQL username
define('DB_PASS', '');           // ← Your MySQL password
```

### Step 3: Deploy Files
- Copy all files to your web server's root (e.g., `htdocs/company-app/`)
- Open browser: `http://localhost/company-app/`

### Step 4: Login
- **Username**: `admin`
- **Password**: `admin123`

---

## ✨ Features

### 🎓 Certificates Module
| Type | Description |
|------|-------------|
| **Intern** | Internship completion certificates |
| **Employee** | Employee appreciation/recognition certificates |
| **IV** | Industrial Visit certificates |

### 📄 Letters Module
| Type | Description |
|------|-------------|
| **Internship** | Internship offer letters |
| **Employee** | Employment appointment letters |
| **Completion** | Service completion letters |
| **Salary** | Salary/compensation letters |

### 📊 Reports Module
- Certificate Reports — Full grid with filters by type
- Letter Reports — Full grid with filters by type
- Search, filter, and print from reports

### 🖨️ Print / Preview
- Beautiful certificate template with gold borders
- Company letterhead auto-filled on all letters
- One-click print from any record

### ⚙️ Company Settings
- Set company name, tagline, address, phone, email, website
- All printed documents auto-use your company details

---

## 🔐 Security Notes
- Change default admin password after first login
- Use HTTPS in production
- Session-based authentication (server-side)
- PDO prepared statements (SQL injection protection)

---

## 📝 Default Admin Credentials
```
Username: admin
Password: admin123
```
> ⚠️ Change password via phpMyAdmin after setup:
> `UPDATE admins SET password = '$2y$10$...' WHERE username = 'admin';`
> Use PHP's `password_hash('yourpassword', PASSWORD_DEFAULT)` to generate hash.
