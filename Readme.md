# PHP and MySQL User Management System

Welcome to the PHP and MySQL User Management System!

This project is developed as a practical learning resource for students who want to understand how to build dynamic web applications using HTML, CSS, PHP, and MySQL.

Students will learn how to register users, log in securely, manage accounts, and interact with a MySQL database.

## 1. Project Overview

The application provides basic user management functionality:

- User registration
- User login and logout
- Password hashing and verification
- Session-based authentication
- View account information
- Update account information
- Delete user accounts
- MySQL database integration
- Prepared statements for database security
- CSRF protection

## 2. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Web page structure |
| CSS3 | Website styling |
| PHP | Server-side programming |
| MySQL | Database management |
| PDO | Database connectivity |
| XAMPP | Local development environment |
| Visual Studio Code | Code editor |
| Git and GitHub | Version control and project sharing |

## 3. Requirements

Before running this project, install the following software:

1. XAMPP
2. Visual Studio Code
3. A modern web browser

Download links:

- XAMPP: https://www.apachefriends.org/
- VS Code: https://code.visualstudio.com/
- PHP documentation: https://www.php.net/
- MySQL documentation: https://dev.mysql.com/doc/



## 4. Installation and Setup

### Step 1: Download the project

Open the GitHub repository.

Click the green **Code** button and select **Download ZIP**.

Extract the downloaded ZIP file.

Alternatively, use Git:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

### Step 2: Copy the project into XAMPP

Copy the extracted project folder into:

```text
C:\xampp\htdocs\
```

Your project location should look like:

```text
C:\xampp\htdocs\smis\
```

### Step 3: Start XAMPP

Open the XAMPP Control Panel.

Start these services:

- Apache
- MySQL

### Step 4: Create the database

Open your browser and visit:

```text
http://localhost/phpmyadmin/
```

Create a database named:

```text
smis
```

Select the database and import the SQL file:

```text
dbscript/database.sql
```


### Step 5: Configure database connection

Open:

```text
config/dbconnection.php
```

Configure your database connection.

Example using PDO:

```php
<?php

$host = "localhost";
$dbname = "user_system";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Database connection failed.");
}
```

Use the database username and password configured on your own computer.

**Note:** If your project uses a different PDO connection variable or session configuration, follow the existing project code rather than replacing it blindly.

### Step 6: Run the application

Open your browser and visit:

```text
http://localhost/smis/
```

You can now explore the application.

## 6. Main Application Features

### User Registration

Users can create an account by providing their email address and password.

Passwords are stored using PHP's `password_hash()` function.

### User Login

Registered users can log in using their email address and password.

The application verifies passwords using:

```php
password_verify($password, $password_hash);
```

### Dashboard

Authenticated users can access their dashboard.

The application uses PHP sessions to maintain login status.

### Account Management

Users can:

- View their account information.
- Update their email address.
- Change their password.
- Delete their own account.

## 7. Security Concepts Demonstrated

This project introduces important web application security concepts:

1. Password hashing
2. Prepared SQL statements
3. Input validation
4. Session authentication
5. Session ID regeneration
6. CSRF protection
7. Authorization checks

These techniques help students understand how to develop safer PHP applications.


## 9. Learning Objectives

After completing this project, students should be able to:

- Understand PHP fundamentals.
- Connect PHP applications to MySQL.
- Use PDO prepared statements.
- Perform CRUD operations.
- Implement user registration and authentication.
- Understand sessions and cookies.
- Apply basic web application security practices.
- Use GitHub to download and manage source code.

## 10. Important Notes

- This project is intended for educational purposes.
- Do not upload real database passwords or private credentials to GitHub.
- Use sample accounts and sample data when practicing.
- Do not use this educational project as a production-ready authentication system without additional security review and testing.

## 11. Author and Contribution

**Developed for educational and practical learning purposes.**

Students are encouraged to study the source code, experiment with the examples, and improve the application.

Happy Coding!

---

**PHP and MySQL Web Development Learning Project**