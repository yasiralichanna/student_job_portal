# Student Job Portal — Setup & Run Guide (CLI)

## Prerequisites
- **XAMPP** installed at `C:\xampp`

---

## Run the Project (4 Commands)

Open **PowerShell** and run these commands one by one:

### Step 1: Copy Project to XAMPP htdocs
```powershell
Copy-Item -Path "C:\Users\ADMIN\Desktop\WE Project" -Destination "C:\xampp\htdocs\WE Project" -Recurse -Force
```

### Step 2: Start Apache & MySQL
```powershell
Start-Process "C:\xampp\apache\bin\httpd.exe" -WindowStyle Hidden
Start-Process "C:\xampp\mysql\bin\mysqld.exe" -ArgumentList "--defaults-file=C:\xampp\mysql\bin\my.ini" -WindowStyle Hidden
```

### Step 3: Import Database (wait 3 seconds after Step 2)
```powershell
Start-Sleep -Seconds 3
cmd /c "C:\xampp\mysql\bin\mysql.exe -u root < ""C:\xampp\htdocs\WE Project\database.sql"""
```

### Step 4: Open in Browser
```powershell
Start-Process "http://localhost/WE%20Project/"
```

---

## Stop the Project

Run this in **PowerShell as Administrator**:

```powershell
taskkill /F /IM httpd.exe
taskkill /F /IM mysqld.exe
```

---

## Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@jobportal.com | admin123 |

> Students and Employers can register from the Register page.

---

## All-in-One Start Script

Copy-paste this entire block to start everything at once:

```powershell
Copy-Item -Path "C:\Users\ADMIN\Desktop\WE Project" -Destination "C:\xampp\htdocs\WE Project" -Recurse -Force; Start-Process "C:\xampp\apache\bin\httpd.exe" -WindowStyle Hidden; Start-Process "C:\xampp\mysql\bin\mysqld.exe" -ArgumentList "--defaults-file=C:\xampp\mysql\bin\my.ini" -WindowStyle Hidden; Start-Sleep -Seconds 3; cmd /c "C:\xampp\mysql\bin\mysql.exe -u root < ""C:\xampp\htdocs\WE Project\database.sql"""; Start-Process "http://localhost/WE%20Project/"
```

---

## All-in-One Stop Script

Run in **PowerShell as Administrator**:

```powershell
taskkill /F /IM httpd.exe; taskkill /F /IM mysqld.exe
```

---

## Pages Overview

| URL | Page |
|-----|------|
| `http://localhost/WE%20Project/` | Landing Page |
| `http://localhost/WE%20Project/auth/login.php` | Login |
| `http://localhost/WE%20Project/auth/register.php` | Register |
| `http://localhost/WE%20Project/student/dashboard.php` | Student Dashboard |
| `http://localhost/WE%20Project/student/browse_jobs.php` | Browse Jobs |
| `http://localhost/WE%20Project/employer/dashboard.php` | Employer Dashboard |
| `http://localhost/WE%20Project/employer/post_job.php` | Post a Job |
| `http://localhost/WE%20Project/admin/dashboard.php` | Admin Dashboard |
| `http://localhost/WE%20Project/admin/manage_users.php` | Manage Users |
| `http://localhost/WE%20Project/admin/manage_jobs.php` | Manage Jobs |

---

## Troubleshooting

| Issue | Fix |
|-------|-----|
| Port 80 in use | Close Skype/IIS, or change Apache port in `C:\xampp\apache\conf\httpd.conf` |
| MySQL won't start | Close other MySQL instances, check `C:\xampp\mysql\data\mysql_error.log` |
| DB connection error | Verify MySQL is running, check `config/db.php` credentials (default: root / no password) |
| Database already exists | Safe to re-run — `CREATE DATABASE IF NOT EXISTS` handles this |
