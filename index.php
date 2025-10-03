<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primary School SMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Primary School SMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/students.php">Students</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/staff.php">Staff</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/attendance.php">Attendance</a></li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] === 'teacher'): ?>
                        <li class="nav-item"><a class="nav-link" href="teacher/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="teacher/classes.php">Classes</a></li>
                        <li class="nav-item"><a class="nav-link" href="teacher/grades.php">Grades</a></li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] === 'parent'): ?>
                        <li class="nav-item"><a class="nav-link" href="parent/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="parent/student.php">Student</a></li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h1>Welcome to Primary School SMS</h1>
                <p class="lead">Your comprehensive school management system</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
