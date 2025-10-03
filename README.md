# Primary School Management System

A comprehensive School Management System designed for primary schools, built with PHP and MySQL.

## Features

- User Authentication (Admin, Teachers, Parents)
- Student Information Management
- Parent Information Management
- Teacher Information Management
- Attendance Tracking
- Grade Management
- Event Management
- Announcement System

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PDO MySQL extension enabled

## Installation

1. Clone this repository to your web server directory
2. Import the database schema:
   ```
   mysql -u root -p < database/schema.sql
   ```
3. Configure your database connection in `config/database.php`
4. Set up your web server to point to the project directory
5. Access the application through your web browser

## Default Admin Credentials

- Username: admin
- Password: admin123

## Directory Structure

```
primary-school-sms/
├── admin/            # Admin dashboard and management
├── teacher/          # Teacher dashboard and tools
├── parent/           # Parent dashboard and student info
├── config/           # Configuration files
├── assets/           # CSS, JS, and other assets
├── database/         # Database schema and migrations
└── includes/         # Common PHP includes
│   ├── routers/
│   │   ├── __init__.py
│   │   ├── auth.py
│   │   ├── students.py
│   │   ├── parents.py
│   │   ├── teachers.py
│   │   ├── attendance.py
│   │   ├── grades.py
│   │   ├── announcements.py
│   │   ├── timetable.py
│   │   └── fees.py
│   ├── database.py
│   └── schemas/
│       ├── __init__.py
│       └── various schema files
├── alembic/
├── requirements.txt
└── README.md
```
