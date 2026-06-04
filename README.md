# User Management System

## 📌 Project Overview

A secure User Management System developed using PHP and MySQL. This project provides user authentication, role-based access control, CRUD operations, profile management, and security features using prepared statements and password hashing.

## 🚀 Features

### Authentication
- User Registration
- User Login
- User Logout
- Password Hashing using `password_hash()`
- Session Management

### Role-Based Access Control
- Admin Role
- User Role
- Restricted Admin Pages
- Secure Access Control

### CRUD Operations
- Add New Users
- View Users
- Update User Information
- Delete Users

### Profile Management
- Edit Profile
- Upload Profile Picture
- Display User Information Dynamically

### Security Features
- Prepared Statements to Prevent SQL Injection
- Server-Side Validation
- Secure Password Storage
- Session-Based Authentication

## 🛠️ Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap
- XAMPP

## 🗄️ Database Design

### Users Table
- id
- name
- email
- password
- role_id
- profile_pic
- created_at

### Roles Table
- id
- role_name

## 📂 Project Structure

```text
user_management/
│
├── register.php
├── login.php
├── logout.php
├── dashboard.php
├── add_user.php
├── edit_user.php
├── delete_user.php
├── profile.php
├── db.php
├── uploads/
├── assets/
├── README.md
└── user_management.sql
```

## ⚙️ Installation

1. Install XAMPP.
2. Copy the project folder into:
   ```
   htdocs/
   ```
3. Start Apache and MySQL.
4. Import `user_management.sql` into phpMyAdmin.
5. Open:
   ```
   http://localhost/user_management
   ```

## 📸 Functionalities Demonstrated

- User Registration
- User Login & Logout
- Admin/User Role Management
- CRUD Operations
- Profile Picture Upload
- Session Handling
- Database Integration
- Secure Authentication

## 🎯 Learning Outcomes

Through this project, I gained hands-on experience in:

- PHP Backend Development
- MySQL Database Integration
- Authentication Systems
- Role-Based Access Control
- CRUD Operations
- Web Security Best Practices
- Session Management

## 👨‍💻 Author

**Bala Murali Vamsi Jagadeesh Kumar Matta**

B.Tech CSE Student  
JNTU-GV College of Engineering, Vizianagaram

## 📜 License

This project was developed as part of a Web Development Internship task for learning and educational purposes.
