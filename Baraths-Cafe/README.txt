BARATH'S CAFE — PHP + MYSQL
================================

REQUIREMENTS
- XAMPP (Apache + MySQL) or PHP hosting with MySQL
- PHP 8.0+ recommended; PDO MySQL enabled

RUN LOCALLY (XAMPP)
1. Extract the Baraths-Cafe folder into C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Choose Import, select database/baraths_cafe.sql, and click Import.
   (The SQL creates the database and tables.)
5. Check config/config.php:
   DB_HOST = localhost
   DB_NAME = baraths_cafe
   DB_USER = root
   DB_PASS = '' (default XAMPP; change if your MySQL has a password)
6. Open http://localhost/Baraths-Cafe/
7. Create the first admin at http://localhost/Baraths-Cafe/setup-admin.php
8. After successful creation, DELETE setup-admin.php.
9. Admin sign in: http://localhost/Baraths-Cafe/admin/login.php

FEATURES
- Responsive cafe homepage and menu
- Customer registration and sign-in
- Table reservation requests
- Customer booking history and status
- Admin dashboard with booking/customer counts
- Admin can confirm/cancel bookings
- Admin can add menu items and hide/show items
- PDO prepared statements, password hashing, CSRF checks

INFINITYFREE DEPLOYMENT
1. Create a MySQL database in the InfinityFree control panel.
2. Import database/baraths_cafe.sql using the hosting phpMyAdmin.
   IMPORTANT: InfinityFree may provide a database name/user/host with a prefix.
3. Update DB_HOST, DB_NAME, DB_USER and DB_PASS in config/config.php
   with the exact values shown by InfinityFree. Do not use localhost for DB_HOST
   unless the hosting panel explicitly says so.
4. Upload the contents of Baraths-Cafe to htdocs (not the outer zip folder).
5. Visit /setup-admin.php once, create admin, then DELETE setup-admin.php.
6. Open /admin/login.php.

NOTES
- Reservations are requests; the admin confirms or cancels them.
- This starter does not process online payments or send email notifications.
- Update menu item image URLs from the admin menu screen if desired.
- For production, use HTTPS and a strong unique admin password.
