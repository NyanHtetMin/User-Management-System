# 👤 User Management System

> A secure, role-based user management portal built with PHP, MySQL, and Bootstrap 5.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## 📖 Description

**User Management System** is a full-stack PHP web application that allows administrators to manage users with role-based access control (RBAC). It supports three user tiers — **User**, **Manager**, and **Admin** — and provides a clean, modern UI with both light and dark mode support.

The project was built as a practical demonstration of core PHP backend skills, PDO database interaction, session-based authentication, and responsive front-end design.

---

## ✨ Features

- 🔐 **User Authentication** — Secure login, registration, and logout using PHP sessions
- 🛡️ **Role-Based Access Control** — Three permission tiers: User, Manager, Admin
- 👤 **Profile Management** — Edit name, phone, and address; upload a profile photo
- 🖼️ **Avatar Upload** — JPEG/PNG photo upload with server-side validation
- 🔍 **Admin Search** — Real-time search by name, email, or role (server-side SQL)
- 📄 **Pagination** — Server-side pagination with ellipsis navigation (10 users/page)
- 🔄 **User Actions** — Suspend, unsuspend, change role, and delete users
- 🌙 **Dark / Light Mode** — Theme toggle persisted via `localStorage`
- 🎨 **Modern UI** — Custom CSS design system with Inter font, gradients, and animations
- 🌱 **Database Seeder** — Faker-powered script to seed test users instantly

---

## 🛠️ Technologies Used

| Layer | Technology |
|---|---|
| Backend | PHP 8.x, PDO |
| Database | MySQL 8.x |
| Frontend | Bootstrap 5, Vanilla CSS, Vanilla JS |
| Font | Google Fonts — Inter |
| Autoloading | Composer (PSR-4) |
| Seeding | FakerPHP `^1.24` |

---

## 📋 Requirements

- **XAMPP** (or any Apache + PHP + MySQL stack)
- PHP **8.0+**
- MySQL **5.7+** / MariaDB **10.4+**
- **Composer** installed globally

---

## 🚀 Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/user-management-system.git
```

Move the project into your XAMPP web root:

```bash
# Windows
move user-management-system C:\xampp\htdocs\UserManagement

# macOS / Linux
mv user-management-system /Applications/XAMPP/htdocs/UserManagement
```

### 2. Install PHP Dependencies

```bash
cd C:\xampp\htdocs\UserManagement
composer install
```

> This installs **FakerPHP** and sets up the PSR-4 autoloader.

### 3. Set Up the Database

1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
3. Create a new database named `project`.
4. Run the following SQL to create the required tables:

```sql
-- Roles table
CREATE TABLE roles (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(50) NOT NULL,
    value INT NOT NULL
);

INSERT INTO roles (name, value) VALUES
    ('User',    1),
    ('Manager', 2),
    ('Admin',   3);

-- Users table
CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    phone      VARCHAR(30),
    address    TEXT,
    password   VARCHAR(255) NOT NULL,
    photo      VARCHAR(255) DEFAULT NULL,
    role_id    INT DEFAULT 1,
    suspended  TINYINT(1) DEFAULT 0,
    created_at DATETIME,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);
```

### 4. Configure Database Connection

Open `_classes/Libs/Database/MySQL.php` and verify the credentials match your XAMPP setup:

```php
public function __construct(
    $dbhost = 'localhost',
    $dbuser = 'root',
    $dbname = 'project',
    $dbpass = '',       // ← change if your MySQL has a password
)
```

### 5. Seed Test Data _(Optional)_

To populate the database with 10 fake users:

```
http://localhost/UserManagement/_actions/populate.php
```

> All seeded users have the password: **`password`**

### 6. Test Accounts

You can manually insert these test accounts into your `users` table in phpMyAdmin, or run the SQL below:

```sql
-- Test Manager Account
INSERT INTO users (name, email, phone, address, password, role_id, photo, suspended, created_at) 
VALUES ('Alice Manager', 'alice@gmail.com', '0912345678', 'Yangon, Myanmar', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 2, NULL, 0, NOW());

-- Test Admin Account
INSERT INTO users (name, email, phone, address, password, role_id, photo, suspended, created_at) 
VALUES ('Bob Admin', 'bob@gmail.com', '0987654321', 'Mandalay, Myanmar', '0d107d09f5bbe40cade3de5c71e9e9b7', 3, NULL, 0, NOW());

-- Test User Account
INSERT INTO users (name, email, phone, address, password, role_id, photo, suspended, created_at) 
VALUES ('John Doe', 'johndoe@gmail.com', '0901234567', 'Naypyidaw, Myanmar', '6da9cb430a1bb235a908581d57e99e4d', 1, NULL, 0, NOW());
```

**Login Credentials**:

| Role | Email | Password |
|------|-------|----------|
| Manager | alice@gmail.com | alicepass |
| Admin | bob@gmail.com | bobpass |
| User | johndoe@gmail.com | johndoepass |

### 7. Run the Project

Open your browser and navigate to:

```
http://localhost/UserManagement
```

Register a new account, then manually set your `role_id` to `3` (Admin) in phpMyAdmin to unlock full admin access.

---

## 🖥️ Usage

| URL | Description |
|---|---|
| `/UserManagement/` | Login page |
| `/UserManagement/register.php` | Register a new account |
| `/UserManagement/profile.php` | View and edit your profile |
| `/UserManagement/admin.php` | Admin panel (Manager/Admin only) |
| `/UserManagement/_actions/populate.php` | Seed 10 fake users (dev only) |

### Default Roles

| Role | Value | Permissions |
|---|---|---|
| User | 1 | View own profile, edit info, upload photo |
| Manager | 2 | All of above + manage other users |
| Admin | 3 | Full access — change roles, suspend, delete |

---

## 📁 Folder Structure

```
UserManagement/
│
├── _actions/               # Form action handlers (controllers)
│   ├── login.php
│   ├── logout.php
│   ├── create.php
│   ├── upload.php
│   ├── update_profile.php
│   ├── role.php
│   ├── suspend.php
│   ├── unsuspend.php
│   ├── delete.php
│   ├── populate.php        # DB seeder (Faker)
│   └── photos/             # Uploaded profile photos
│
├── _classes/               # Application classes (models & helpers)
│   ├── Libs/
│   │   └── Database/
│   │       ├── MySQL.php       # PDO database connection
│   │       └── Userstable.php  # User CRUD operations
│   └── Helpers/
│       ├── Auth.php            # Session authentication check
│       └── HTTP.php            # Redirect helper
│
├── css/
│   ├── bootstrap.min.css
│   └── style.css           # Custom design system (dark/light mode)
│
├── js/
│   └── bootstrap.bundle.min.js
│
├── vendor/                 # Composer autoload & dependencies
├── composer.json
│
├── index.php               # Login page
├── register.php            # Registration page
├── profile.php             # User profile page
└── admin.php               # Admin user management panel
```

---

## 🤝 Contributing

Contributions are welcome! To contribute:

1. Fork this repository
2. Create a feature branch: `git checkout -b feature/your-feature-name`
3. Commit your changes: `git commit -m "Add: your feature description"`
4. Push to your fork: `git push origin feature/your-feature-name`
5. Open a **Pull Request**

Please make sure your code follows the existing structure and is well-commented.

---

## 🔒 Security Notes

> This project uses **MD5** for password hashing, which is intentional for simplicity in a learning context.  
> For production use, replace MD5 with **`password_hash()`** / **`password_verify()`** (bcrypt).

---

## 📄 License

This project is licensed under the **MIT License** — you are free to use, modify, and distribute it.

```
MIT License

Copyright (c) 2024 nyan

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.
```

---

<div align="center">
  Made with ❤️ using PHP & Bootstrap 5
</div>
