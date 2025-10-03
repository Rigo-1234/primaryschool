<?php
session_start();
require_once '../config/database.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">Primary School SMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Home</a>
                </li>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/dashboard.php">Admin Dashboard</a>
                    </li>
                <?php endif; ?>
                <?php if ($_SESSION['role'] === 'teacher'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="teacher/dashboard.php">Teacher Dashboard</a>
                    </li>
                <?php endif; ?>
                <?php if ($_SESSION['role'] === 'parent'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="parent/dashboard.php">Parent Dashboard</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
