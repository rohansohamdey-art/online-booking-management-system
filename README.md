# 🌐 Online Booking Management System

### Book Your Service in a Few Clicks!

An easy-to-use **Online Booking Management System** developed using PHP and MySQL. This project allows customers to submit online booking requests and administrators to manage bookings through an admin dashboard.

---

## 🚀 Project Overview

The Online Booking Management System is designed to simplify the booking process. Customers can select services, choose their preferred date and time, and submit booking requests online.

Administrators can view all bookings, manage booking statuses, and delete booking records through a simple dashboard.

## ✨ Key Features

![alt text](image.png)

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website Structure |
| CSS3 | Website Styling |
| PHP | Backend Development |
| MySQL | Database Management |
| JavaScript | Frontend Interaction |
| XAMPP | Local Server |

## 🏗️ System Architecture

## ⚙️ Installation & Setup

1. Install [XAMPP](https://www.apachefriends.org/).
2. Start Apache and MySQL from XAMPP Control Panel.
3. Clone this repository:

   ```bash
   git clone https://github.com/rohansohamdey-art/online-booking-management-system.git
   ```

4. Move the project folder into:

   `C:\xampp\htdocs\`

5. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

6. Import the `db.sql` file.
7. Open `config.php` and configure your database credentials.
8. Run the project:

   `http://localhost/online_booking_management_system/`

## 🔄 Booking Workflow

```mermaid
flowchart TD
    A([Start]) --> B[Open Website]
    B --> C[Enter Customer Details]
    C --> D[Select Service]
    D --> E[Choose Date and Time]
    E --> F[Submit Booking]
    F --> G{Valid Information?}
    G -- No --> C
    G -- Yes --> H[Save to MySQL]
    H --> I[Admin Reviews Booking]
    I --> J[Confirm or Cancel]
    J --> K([End])
```

## 📁 Project Structure

```text
online_booking_management_system/
│
├── admin.php
├── config.php
├── db.sql
├── index.php
├── style.css
└── README.md
```

## ⚙️ Installation & Setup

1. Install [XAMPP](https://www.apachefriends.org/).
2. Start Apache and MySQL.
3. Copy the project folder into:

   `C:\xampp\htdocs\`

4. Open phpMyAdmin:

   `http://localhost/phpmyadmin/`

5. Import the `db.sql` file.
6. Open the project in your browser:

   `http://localhost/online_booking_management_system/`

7. Open the admin dashboard:

   `http://localhost/online_booking_management_system/admin.php`

## 📸 Screenshots

### 1. Customer Booking Page

_Add your booking form screenshot here._

### 2. Admin Dashboard

_Add your admin dashboard screenshot here._

### 3. Booking Status Management

_Add your confirmed booking screenshot here._

## 🎯 Project Objectives

- To simplify the online booking process.
- To reduce manual booking management.
- To maintain customer booking records.
- To provide an easy administration system.
- To demonstrate PHP and MySQL backend development.

## 👨‍💻 Author

**Soham Dey**

BCA Student | Aspiring Software Developer | Full Stack Developer

📍 Basirhat, West Bengal, India

## ⭐ Support

If you find this project useful, consider giving this repository a ⭐ Star!

---

**Built with ❤️ using PHP & MySQL.**