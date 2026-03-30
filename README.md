# Online Complaint Management System (OCMS)

A complete **full-stack PHP + MySQL** project with modern UI, role-based dashboards, complaint tracking, and admin analytics.

## ✅ Features Implemented
- User registration/login with **password hashing**
- Session-based authentication for user/admin
- Complaint submission with server-side + client-side validation
- Complaint tracking using **AJAX** (`user/track_api.php`)
- Admin complaint management (update status/delete)
- Search and filter in admin complaint table
- Dashboard stats and charts (Chart.js)
- Responsive UI with animations, loader, alerts, and Font Awesome icons

## 📁 Folder Structure
- `/css` – styling
- `/js` – scripts
- `/images` – static assets
- `/includes` – shared PHP components (`db.php`, header/footer, auth guards)
- `/admin` – admin login/dashboard/manage complaints
- `/user` – user dashboard/complaint/track pages

## 🚀 XAMPP Setup Instructions
1. Install and open **XAMPP Control Panel**.
2. Start **Apache** and **MySQL**.
3. Copy this project folder to:  
   `C:/xampp/htdocs/ocms` (Windows)  
   or `/opt/lampp/htdocs/ocms` (Linux)
4. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
5. Import SQL file: `ocms.sql`.
6. In browser, run: `http://localhost/ocms/index.php`.

## 🔐 Demo Credentials
- **Admin Login**
  - Username: `admin`
  - Password: `admin123`

## 📌 Important Notes
- DB config file: `includes/db.php`
- Ensure database name is `ocms_db` (or update config accordingly).
- This project is fully compatible with **XAMPP + core PHP**.

## 🎓 Academic Presentation Tips (BCA Final Year)
When presenting in college, explain in this order:
1. Problem statement and need for complaint automation.
2. Architecture: frontend (HTML/CSS/JS) + backend (PHP) + DB (MySQL).
3. Security: password hashing, prepared statements, sanitization.
4. Live flow: user registration → complaint submit → admin update → user track.
5. Analytics dashboard impact and future scope.
