# PHP User Management System

A simple PHP + MySQL project for user registration, login, dashboard management, and AJAX-based delete functionality.

## Features

* User Registration
* User Login
* Session-based Authentication
* Dashboard to view all users
* Search users by name or email
* Edit user details
* Delete user (with AJAX)
* Logout system

## Technologies Used

* PHP
* MySQL
* HTML
* CSS
* JavaScript (AJAX using XMLHttpRequest)
* XAMPP / Localhost

## Project Structure

* `register.php` → User registration form
* `login.php` → User login form
* `dashboard.php` → Main dashboard after login
* `edit.php` → Edit user details
* `delete.php` → Delete user from database
* `logout.php` → Logout user session
* `config/db.php` → Database connection
* `css/` → Stylesheets

## Database

Create a MySQL database and a `users` table with fields like:

* id
* full_name
* email
* password

## How AJAX is Used

AJAX is used in delete functionality.

When the Delete button is clicked:

1. JavaScript sends user ID to `delete.php`
2. PHP deletes the user from database
3. Response is returned
4. Page reloads to show updated data

This avoids direct page redirection and makes the project cleaner.

## How to Run

1. Move project folder to `htdocs`
2. Start Apache and MySQL in XAMPP
3. Import database in phpMyAdmin
4. Open browser and run project using localhost

Example:

`http://localhost/your-folder-name/`

## Note

This project is made for learning CRUD operations, sessions, database connection, and basic AJAX in PHP.
