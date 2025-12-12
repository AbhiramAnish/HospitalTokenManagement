<?php
session_start();
include "../db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM patients WHERE patient_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: patients.php");
    exit();
}

$result = $conn->query("SELECT * FROM patients ORDER BY patient_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Patients</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark p-3">
    <div class="container-fluid">
    <a class="navbar-brand fs-3 fw-bold">Manage Patients</a>
    <div class="ms-auto">
    <button onclick="location.href='adminHome.php'" class="btn btn-outline-light me-2">Home</button>
    <button onclick="location.href='logout.php'" class="btn btn-outline-danger text-light">Logout</button>
    </div>
    </div>
    </nav>

<div class="container mt-4">
    <h3>Existing Patients</h3>

    <table class="table table-striped table-bordered mt-3">
        <tr class="table-dark">
            <th>Sl No</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th class="text-center">Actions</th>
        </tr>

        <?php
        $i=1;
        while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $i?></td>
            <td><?= $row['patient_name'] ?></td>
            <td><?= $row['patient_phone'] ?></td>
            <td><?= $row['patient_address'] ?></td>
            <td class="text-center">
                <a href="updatePatient.php?patient_id=<?= $row['patient_id'] ?>" class="btn btn-warning btn-sm me-2">Edit</a>
                <a href="patients.php?delete=<?= $row['patient_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this patient?')">Delete</a>
            </td>
        </tr>
        <?php
        $i++;
        } ?>
    </table>

</div>

</body>
</html>
