ONLINE BOOKING MANAGEMENT SYSTEM
Technology: PHP, MySQL, HTML, CSS
Designed for a simple college project demonstration.

SETUP (XAMPP)
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the folder "online_booking_management_system" into:
   C:\xampp\htdocs\
4. Open http://localhost/phpmyadmin
5. Select Import, choose db.sql from this project folder, then click Import/Go.
   This creates database online_booking_db and the bookings table.
6. Check config.php. Default XAMPP settings are:
   username = root
   password = blank
   If your MySQL password is different, update $password.
7. Open:
   http://localhost/online_booking_management_system/
8. Submit a test booking.
9. Open the Admin Dashboard link, or visit:
   http://localhost/online_booking_management_system/admin.php
10. Change a booking status or delete a test booking to verify admin functions.

PROJECT MODULES
- Customer module: submits a booking.
- PHP backend: validates input and inserts data using PDO prepared statements.
- MySQL database: stores booking details and status.
- Admin module: lists bookings, changes status, deletes bookings.

IMPORTANT
This is a local college demonstration project. The demo admin page has no login.
Do not deploy it publicly without adding admin authentication, CSRF protection,
and appropriate production security controls.

COMMON PROBLEMS
- "Database connection failed": ensure MySQL is running and config.php credentials match.
- "Not Found": ensure the project folder is inside htdocs and URL folder name matches.
- Empty dashboard: submit a booking from the home page first.
