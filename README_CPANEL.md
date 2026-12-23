# Techno World BD (টেকনো ওয়ার্ল্ড বি.ডি) — cPanel Deployment Guide

Developer: **Jainal Abedin** (https://jainalabedin.com) — CEO, **Dream Career IT Bangladesh** (https://dcitbd.com)

## Architecture
- **Backend**: Laravel-structured PHP 8.x MVC (`app/Core`, `app/Models`, `app/Controllers`, `routes/web.php`, `resources/views`, `artisan.php`) with **zero external Composer vendor dependencies** so it runs immediately on any cPanel shared hosting.
- **Database**: MySQL / MariaDB (via PDO prepared statements). All updates persist live in the database across every browser and device.
- **Python Utilities (`python_tools/`)**:
  - `backup_manager.py` — Full site ZIP backup (run via cPanel Cron or SSH).
  - `bulk_import_validator.py` — Validates product CSV files before bulk upload.
  - `fraud_scorer.py` — Fraud risk scoring companion script.
  - `report_exporter.py` — Exports orders JSON to UTF-8 CSV reports.

## Step-by-Step cPanel Hosting Setup
1. Log in to **cPanel** → **File Manager** → open `public_html` (or your addon domain root).
2. Upload `techno-world-bd.zip` and click **Extract**.
3. Go to **cPanel → MySQL Databases**:
   - Create a new database (e.g., `cpaneluser_twbd`).
   - Create a database user & strong password.
   - Add the user to the database with **ALL PRIVILEGES**.
4. Open **`https://yourdomain.com/install.php`** in your browser:
   - Enter the Database Host (`localhost`), Database Name, Username, and Password.
   - Click **ইন্সটল করুন**. It automatically imports `database/schema.sql`, sets the secure bcrypt password for `admin-TWBD`, and updates `config/config.php`.
5. **Important Security Step**: After installation completes, delete or rename `install.php` in cPanel File Manager.
6. Set writable permissions (`755` or `775`) on:
   - `storage/uploads/`
   - `storage/backups/`
   - `storage/logs/`

## Admin Login Credentials
- Login URL: `https://yourdomain.com/login/admin`
- User ID: `admin-TWBD`
- Password: `Twbd@2026`

## Google OAuth & Email Verification
- Go to **Admin Panel → ৮.৬ ওয়েবসাইট তথ্য আপডেট** to enter your `Google Client ID` and `Google Client Secret`.
- Authorized redirect URI in Google Cloud Console: `https://yourdomain.com/auth/google/callback`
- Email verification uses PHP `mail()` with sender `contact@technoworldbd.com`.

## Backups
- **From Browser**: Admin Panel → **ডাটাবেস ব্যাকআপ** → create & download `.sql` dumps anytime.
- **From CLI/Cron**:
  - `php artisan.php backup`
  - `python3 python_tools/backup_manager.py`
