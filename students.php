<?php
include 'db_connect.php';
$message = "";

if (isset($_POST['submit'])) {
    $matricNo = $_POST['matricNo'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $departmentID = $_POST['departmentID'];

    $sql = "INSERT INTO Students (MatricNo, FirstName, LastName, Email, Phone, DepartmentID)
            VALUES ('$matricNo', '$firstName', '$lastName', '$email', '$phone', '$departmentID')";
    if ($conn->query($sql) === true) {
        $message = "<div class='alert alert-success'>Student added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
    }
}

$deptResult = $conn->query("SELECT DepartmentID, DepartmentName FROM Departments");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4">Add Student</h2>
            <?php echo $message; ?>
            <form method="post">
                <div class="mb-3">
                    <label>Matric No</label>
                    <input type="text" name="matricNo" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>First Name</label>
                    <input type="text" name="firstName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Last Name</label>
                    <input type="text" name="lastName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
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
                <button type="submit" name="submit" class="btn btn-primary">Add Student</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
