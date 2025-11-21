📌 Login & Registration System (PHP + MySQL)

A simple single-file PHP project that demonstrates:

User Registration

Password Hashing using password_hash()

Secure Login Authentication

PHP Sessions

Logout Functionality

Perfect for beginners, interview preparation, and learning PHP authentication.


image : ![Screenshot 2025-11-21 145446](https://github.com/user-attachments/assets/7387b1ac-1b0f-4628-8320-700c53e5f219)

image : ![Screenshot 2025-11-21 145547](https://github.com/user-attachments/assets/698970c3-e256-40ff-a284-e7d9159f6180)




🚀 Features
✅ User Registration

Create new accounts

Passwords stored securely using password_hash()

Username duplication check

✅ User Login

Secure login with password_verify()

Session-based authentication

✅ Logout System

Destroy session

Redirect user to login screen

✅ Security Concepts

SQL Injection prevention using mysqli_real_escape_string()

Password hashing

Session handling

📂 Project Structure
/project-folder
│── auth.php          # Main single-file project
└── README.md

🛠️ Technologies Used

PHP (Core logic, sessions, authentication)

MySQL (User table)

HTML + CSS (UI)

password_hash() & password_verify() (Security)

🗄️ Database Setup

Create the database using the following SQL:

CREATE DATABASE login_system;

USE login_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

▶️ How to Run the Project
1. Install XAMPP / WAMP

Start:

Apache

MySQL

2. Add the Project File

Copy auth.php into:

C:\xampp\htdocs\

3. Create the Database

Open:
http://localhost/phpmyadmin
Run the SQL above.

4. Start the Project

Open:

http://localhost/auth.php

📘 How It Works
🔐 Registration Process

User enters username + password

Password gets hashed

Saved into MySQL

🔑 Login Process

User enters credentials

System checks username

Verifies password with password_verify()

Creates PHP session

🚪 Logout

session_destroy()

Redirect to login
