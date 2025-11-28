<?php
include 'db_connect.php';
$message = "";

if (isset($_POST['submit'])) {
    $matricNo = $_POST['matricNo'];
    $sessionID = $_POST['sessionID'];
    $courseID = $_POST['courseID'];

    $conn->query("INSERT INTO Registration (MatricNo, SessionID) VALUES ('$matricNo', '$sessionID')");
    $registrationID = $conn->insert_id;

    $sql = "INSERT INTO Registration_Course (RegistrationID, CourseID) VALUES ('$registrationID', '$courseID')";
    if ($conn->query($sql) === true) {
        $message = "<div class='alert alert-success'>Registration successful!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
    }
}

$studentsResult = $conn->query("SELECT MatricNo, FirstName, LastName FROM Students");
$sessionsResult = $conn->query("SELECT SessionID, SessionName FROM Session");
$coursesResult = $conn->query("SELECT CourseID, CourseName FROM Courses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4">Register Student for Course</h2>
            <?php echo $message; ?>
            <form method="post">
                <div class="mb-3">
                    <label>Student</label>
                    <select name="matricNo" class="form-select" required>
                        <option value="">Select Student</option>
                        <?php while ($row = $studentsResult->fetch_assoc()) {
                            echo "<option value='".$row['MatricNo']."'>".$row['FirstName']." ".$row['LastName']." (".$row['MatricNo'].")</option>";
                        } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Session</label>
                    <select name="sessionID" class="form-select" required>
                        <option value="">Select Session</option>
                        <?php while ($row = $sessionsResult->fetch_assoc()) {
                            echo "<option value='".$row['SessionID']."'>".$row['SessionName']."</option>";
                        } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Course</label>
                    <select name="courseID" class="form-select" required>
                        <option value="">Select Course</option>
                        <?php while ($row = $coursesResult->fetch_assoc()) {
                            echo "<option value='".$row['CourseID']."'>".$row['CourseName']."</option>";
                        } ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Register</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
