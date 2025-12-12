<?php
session_start();
include "../db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

if (!isset($_GET['patient_id'])) {
    header("Location: patients.php");
    exit();
}

$patient_id = $_GET['patient_id'];

// Fetch existing patient details
$stmt = $conn->prepare("SELECT * FROM patients WHERE patient_id=?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: patients.php");
    exit();
}

$patient = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmtUpdate = $conn->prepare("UPDATE patients SET patient_name=?, patient_phone=?, patient_address=? WHERE patient_id=?");
    $stmtUpdate->bind_param("sssi", $_POST['patient_name'], $_POST['patient_phone'], $_POST['patient_address'], $_POST['patient_id']);
    $stmtUpdate->execute();
    header("Location: patients.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Patient</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5" style="max-width:500px;">
    <h3>Update Patient Details</h3>
    <form method="post">
        <input type="hidden" name="patient_id" value="<?= $patient['patient_id'] ?>">

        <label class="form-label mt-2">Patient Name</label>
        <input type="text" name="patient_name" class="form-control" value="<?= $patient['patient_name'] ?>" required>

        <label class="form-label mt-2">Phone</label>
        <input type="text" name="patient_phone" class="form-control" value="<?= $patient['patient_phone'] ?>" required>

        <label class="form-label mt-2">Address</label>
        <input type="text" name="patient_address" class="form-control" value="<?= $patient['patient_address'] ?>" required>

        <button type="submit" class="btn btn-success w-100 mt-3">Update</button>
        <a href="patients.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
    </form>
</div>

</body>
</html>
