<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Course Registration System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title text-center mb-4">Course Registration System</h1>

            <h4>Forms</h4>
            <div class="list-group mb-3">
                <a href="students.php" class="list-group-item list-group-item-action">Add Student</a>
                <a href="courses.php" class="list-group-item list-group-item-action">Add Course</a>
                <a href="registration.php" class="list-group-item list-group-item-action">Register Student for Course</a>
            </div>

            <h4>Reports</h4>
            <div class="list-group">
                <a href="reports.php" class="list-group-item list-group-item-action">Generate Reports</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
