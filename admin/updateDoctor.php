<?php
session_start();
include "../db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

if (!isset($_GET['doc_id'])) {
    header("Location: doctors.php");
    exit();
}

$doc_id = $_GET['doc_id'];

$stmt = $conn->prepare("SELECT * FROM doctors WHERE doc_id=?");
$stmt->bind_param("i", $doc_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: doctors.php");
    exit();
}

$doctor = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmtUpdate = $conn->prepare("UPDATE doctors SET doc_name=?, specialization=?, phone=?, address=? WHERE doc_id=?");
    $stmtUpdate->bind_param("ssssi", $_POST['doc_name'], $_POST['specialization'], $_POST['phone'], $_POST['address'], $_POST['doc_id']);
    $stmtUpdate->execute();
    header("Location: doctors.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Doctor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5" style="max-width:500px;">
    <h3>Update Doctor Details</h3>
    <form method="post">
        <input type="hidden" name="doc_id" value="<?= $doctor['doc_id'] ?>">

        <label class="form-label mt-2">Doctor Name</label>
        <input type="text" name="doc_name" class="form-control" value="<?= $doctor['doc_name'] ?>" required>

        <label class="form-label mt-2">Specialization</label>
        <input type="text" name="specialization" class="form-control" value="<?= $doctor['specialization'] ?>" required>

        <label class="form-label mt-2">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= $doctor['phone'] ?>" required>

        <label class="form-label mt-2">Address</label>
        <input type="text" name="address" class="form-control" value="<?= $doctor['address'] ?>" required>

        <button type="submit" class="btn btn-success w-100 mt-3">Update</button>
        <a href="doctors.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
    </form>
</div>

</body>
</html>
