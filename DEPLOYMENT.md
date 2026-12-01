# IOMS — Integrated Organization Management System
**Organization Demo Identity:** Abyssinia Organizational Development Center (Addis Ababa, Ethiopia)  
**Stack:** Laravel 13 (PHP 8.4) • MySQL 8.4 / MariaDB • Blade • Tailwind CSS • Alpine.js • ApexCharts • QRCode.js • Html5-QRCode

---

## 1. Local / Staging Setup

```bash
# 1. Install PHP dependencies
composer install --no-dev --optimize-autoloader

# 2. Configure environment
cp .env.example .env
php artisan key:generate
# Set DB_CONNECTION=mysql, DB_DATABASE=ioms, DB_USERNAME=..., DB_PASSWORD=...

# 3. Run migrations & seed interconnected demo data
php artisan migrate --force
php artisan db:seed --force

# 4. Link storage & start server
php artisan storage:link
php artisan serve --port=8085
```

---

## 2. Production Deployment Checklist

1. **HTTPS & Web Server:** Configure Nginx or Apache pointing `DocumentRoot` to `/public` with valid SSL/TLS (Let's Encrypt or Cloud Load Balancer).
2. **Environment (`.env`):**
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://your-domain.com`
   - `DB_CONNECTION=mysql` with strong database credentials
   - `MAIL_MAILER=smtp` with real SMTP credentials
3. **Optimization & Caching:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. **Permissions:** Ensure `storage/` and `bootstrap/cache/` are writable by the web server user (`www-data`).
5. **Queues & Backups:** Run `php artisan queue:work` via Supervisor and schedule daily `mysqldump` backups.

---

## 3. Demonstration Accounts (Password: `Demo@2026!`)

| Role | Email | Portal / Scope |
| :--- | :--- | :--- |
| Super Administrator | `admin@ioms.demo` | Full system, RBAC, Audit Logs & all modules |
| Management | `management@ioms.demo` | Executive Dashboard, Analytics & Approvals |
| HR Manager | `hr@ioms.demo` | Employees, GPS Attendance, Leave, Payroll & Loans |
| Finance Officer | `finance@ioms.demo` | Quotations, Invoices, Payments & Ledger |
| Receptionist | `reception@ioms.demo` | Room Kanban, Reservations & QR Check-In |
| Trainer | `trainer@ioms.demo` | Training Programs & Facilities |
| Cleaner | `cleaner@ioms.demo` | Housekeeping Queue & Room Readiness |
| Employee | `employee@ioms.demo` | Self-Service GPS Clock-In, Leave & Payslips |
| Guest | `guest@ioms.demo` | Guest Portal, Bookings, QR Pass & Sandbox Pay |
