# Digital-Examination-Management-Platform-
Digital Examination Management Platform is an online exam system for setup online quiz with so many functionality.
It is a PHP,MySQL project with quizzes of different subjects.

## Features
- **New Subjects**: C Programming, Java, Python, Data Structures, DBMS, Networking
- **60 Questions**: 10 multiple-choice questions per subject
- **Beginner to Intermediate Level**: Suitable for programming students
- Forgot Password,Download report,etc.

## Installation & Setup

### Step 1: Install Web Server Environment
You need a web server with PHP and MySQL. Recommended options:
- **XAMPP** (https://www.apachefriends.org/) - Easiest for beginners

### Step 2: Database Setup
**Option A: Using the provided script (Recommended)**
1. Start your web server (XAMPP Control Panel → Start Apache and MySQL)
2. Run `setup_database.bat` (Windows) or `setup_database.ps1` (PowerShell)
3. Enter MySQL root password when prompted (usually empty/blank)

**Option B: Manual Setup**
1. Open phpMyAdmin (usually http://localhost/phpmyadmin)
2. Drop the existing `project` database if it exists
3. Create a new database named `project`
4. Import the `project.sql` file

### Step 3: Deploy the Application
1. Copy the entire project folder to your web server's document root:
   - XAMPP: `C:\xampp\htdocs\`
   - WAMP: `C:\wamp\www\`
2. Access the application at: `http://localhost/exam`

### Step 4: Admin Access
- **Email**: divyacimage06@gmail.com
- **Password**: 123456
- **Note**: Password is MD5 encrypted in database

## Available Quizzes
1. **C Programming** - 10 MCQs on basics, functions, pointers
2. **Java Programming** - 10 MCQs on OOP, JVM, syntax
3. **Python Programming** - 10 MCQs on data types, functions, paradigms
4. **Data Structures** - 10 MCQs on stacks, queues, trees, graphs
5. **Database Management Systems** - 10 MCQs on SQL, normalization, keys
6. **Computer Networking** - 10 MCQs on protocols, OSI model, TCP/UDP

## Scoring System
- **Correct Answer**: +2 points
- **Wrong Answer**: -1 point
- **Time Limit**: 10 minutes per quiz

## Troubleshooting
- **Database Connection Error**: Check MySQL is running and credentials in `dbConnection.php`
- **Page Not Loading**: Ensure PHP is enabled and project is in correct web root
- **Admin Login Issues**: Verify email/password, check database import

For any query or feedback contact me at divyacimage06@gmail.com.

**Updated**: April 2026

