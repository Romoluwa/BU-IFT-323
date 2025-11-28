<?php
include 'db_connect.php';
$message = "";

if (isset($_POST['submit'])) {
    $courseName = $_POST['courseName'];
    $courseCode = $_POST['courseCode'];
    $departmentID = $_POST['departmentID'];
    $creditUnits = $_POST['creditUnits'];

    $sql = "INSERT INTO Courses (CourseName, CourseCode, DepartmentID, CreditUnits)
            VALUES ('$courseName', '$courseCode', '$departmentID', '$creditUnits')";
    if ($conn->query($sql) === true) {
        $message = "<div class='alert alert-success'>Course added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
    }
}

$deptResult = $conn->query("SELECT DepartmentID, DepartmentName FROM Departments");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4">Add Course</h2>
            <?php echo $message; ?>
            <form method="post">
                <div class="mb-3">
                    <label>Course Name</label>
                    <input type="text" name="courseName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Course Code</label>
                    <input type="text" name="courseCode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Department</label>
                    <select name="departmentID" class="form-select" required>
                        <option value="">Select Department</option>
                        <?php while ($row = $deptResult->fetch_assoc()) {
                            echo "<option value='".$row['DepartmentID']."'>".$row['DepartmentName']."</option>";
                        } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Credit Units</label>
                    <input type="number" name="creditUnits" class="form-control" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Add Course</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
