<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4">Reports</h2>

            <!-- Student Course Report -->
            <h4>Student Course Report</h4>
            <?php $studentsResult = $conn->query("SELECT MatricNo, FirstName, LastName FROM Students"); ?>
            <form method="post" class="mb-4">
                <select name="matricNo" class="form-select mb-2" required>
                    <option value="">Select Student</option>
                    <?php while ($row = $studentsResult->fetch_assoc()) {
                        echo "<option value='".$row['MatricNo']."'>".$row['FirstName']." ".$row['LastName']." (".$row['MatricNo'].")</option>";
                    } ?>
                </select>
                <button type="submit" name="showStudentCourses" class="btn btn-primary">Show Courses</button>
            </form>

            <?php
            if (isset($_POST['showStudentCourses'])) {
                $matricNo = $_POST['matricNo'];
                $sql = "SELECT s.MatricNo, s.FirstName, s.LastName, c.CourseCode, c.CourseName
                        FROM Students s
                        JOIN Registration r ON s.MatricNo = r.MatricNo
                        JOIN Registration_Course rc ON r.RegistrationID = rc.RegistrationID
                        JOIN Courses c ON rc.CourseID = c.CourseID
                        WHERE s.MatricNo = '$matricNo'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    echo "<table class='table table-bordered mt-3'><tr><th>Matric No</th><th>Name</th><th>Course Code</th><th>Course Name</th></tr>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr><td>".$row['MatricNo']."</td><td>".$row['FirstName']." ".$row['LastName']."</td><td>".$row['CourseCode']."</td><td>".$row['CourseName']."</td></tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<div class='alert alert-warning'>No courses found for this student.</div>";
                }
            }
?>

            <hr>

            <!-- Course Enrollment Report -->
            <h4>Course Enrollment Report</h4>
            <?php $sessionsResult = $conn->query("SELECT SessionID, SessionName FROM Session"); ?>
            <form method="post" class="mb-4">
                <select name="sessionID" class="form-select mb-2" required>
                    <option value="">Select Session</option>
                    <?php while ($row = $sessionsResult->fetch_assoc()) {
                        echo "<option value='".$row['SessionID']."'>".$row['SessionName']."</option>";
                    } ?>
                </select>
                <button type="submit" name="showCourseEnrollment" class="btn btn-primary">Show Enrollment</button>
            </form>

            <?php
            if (isset($_POST['showCourseEnrollment'])) {
                $sessionID = $_POST['sessionID'];
                $sql = "SELECT c.CourseCode, c.CourseName, COUNT(rc.RegistrationID) AS TotalStudents
                        FROM Courses c
                        LEFT JOIN Registration_Course rc ON c.CourseID = rc.CourseID
                        LEFT JOIN Registration r ON rc.RegistrationID = r.RegistrationID
                        WHERE r.SessionID = '$sessionID'
                        GROUP BY c.CourseID, c.CourseName";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    echo "<table class='table table-bordered mt-3'><tr><th>Course Code</th><th>Course Name</th><th>Total Students</th></tr>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr><td>".$row['CourseCode']."</td><td>".$row['CourseName']."</td><td>".$row['TotalStudents']."</td></tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<div class='alert alert-warning'>No registrations found for this session.</div>";
                }
            }
?>
            <a href="index.php" class="btn btn-secondary mt-3">Back</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
