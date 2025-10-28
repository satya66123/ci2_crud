# 🚀 CodeIgniter 2 CRUD Application

A simple CRUD (Create, Read, Update, Delete) application built using **CodeIgniter 2**, demonstrating user management with:

- Unique email validation (no duplicate emails)
- Red validation error messages
- Green flash success/error messages
- Auto-hide notifications
- Serial number display (no database IDs shown)
- Clean and minimal views

---

## 📁 Folder Structure

ci2_crud_app/
├── application/
│ ├── config/
│ ├── controllers/
│ │ └── Users.php
│ ├── models/
│ │ └── User_model.php
│ ├── views/
│ │ └── users/
│ │ ├── index.php
│ │ ├── create.php
│ │ └── edit.php
│ └── ...
├── system/
├── index.php
└── README.md

yaml
Copy code

---

## ⚙️ Requirements

- PHP 8.0+ (works with fixes for dynamic property deprecation)
- MySQL 5.7+ / MariaDB
- Apache / WAMP / XAMPP
- Composer (optional)

---

## 🧰 Setup Instructions

### 1️⃣ Clone or Copy Project

```bash
C:\wamp64\www\ci2_crud_app
Or use your XAMPP htdocs folder.

2️⃣ Create Database
sql
Copy code
CREATE DATABASE ci2_crud_app;

USE ci2_crud_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);
3️⃣ Configure Database
Edit:

arduino
Copy code
application/config/database.php
php
Copy code
$db['default']['username'] = 'root';
$db['default']['password'] = '';
$db['default']['database'] = 'ci2_crud_app';
$db['default']['dbdriver'] = 'mysqli';
4️⃣ Enable Sessions and Helpers
Edit:

arduino
Copy code
application/config/autoload.php
php
Copy code
$autoload['libraries'] = array('database', 'session', 'form_validation');
$autoload['helper'] = array('url', 'form');
And set an encryption key in:

arduino
Copy code
application/config/config.php
php
Copy code
$config['encryption_key'] = 'mySecretKey123!';
🧩 Features Overview
✅ Create
Adds new user with name and unique email.

Validation errors shown in red.

Success flash message on success.

✅ Read
Lists all users in a clean HTML table.

Shows Serial Number (Sl No) instead of database ID.

✅ Update
Allows editing user details.

Keeps same email if unchanged.

Validates uniqueness only when email changes.

Success message shown after update.

✅ Delete
Prompts confirmation before deletion.

Shows green flash message when deleted successfully.

💬 Flash Messages
Success:

Green box with confirmation message (auto hides in 4s).

Error:

Red box for validation or DB errors.

Displayed using CodeIgniter’s flashdata in the views.

🎨 UI Preview
Sl No	Name	Email	Actions
1	John Doe	john@example.com	Edit / Delete
2	Jane Smith	jane@example.com	Edit / Delete

🔍 URL Routes
Action	URL	Method
List Users	/users	GET
Add User	/users/create	POST
Edit User	/users/edit/{id}	POST
Delete User	/users/delete/{id}	GET

🧠 Validation Rules
Field	Rules
Name	required
Email	required, valid_email, unique (on create or when changed on edit)

🧪 Troubleshooting
❌ “Creation of dynamic property…” warnings
CodeIgniter 2 is old and not PHP 8.2+ compatible.
Fix by adding this file:

system/core/DynamicPropertyFix.php

php
Copy code
<?php
// Fix deprecated dynamic property warnings
if (PHP_VERSION_ID >= 82000) {
    #[AllowDynamicProperties]
    class CI_Controller {}
    #[AllowDynamicProperties]
    class CI_Model {}
}
Include this in index.php:

php
Copy code
require_once BASEPATH . 'core/DynamicPropertyFix.php';
🧾 License
This project is open-source and free to use for educational purposes.