<?php
session_start();
include "../db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO doctors (doc_name, specialization, phone, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['doc_name'], $_POST['specialization'], $_POST['phone'], $_POST['address']);
    $stmt->execute();
    header("Location: doctors.php");
    exit();
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM doctors WHERE doc_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: doctors.php");
    exit();
}

$result = $conn->query("SELECT * FROM doctors ORDER BY doc_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark p-3">
<div class="container-fluid">
<a class="navbar-brand fs-3 fw-bold">Manage Doctors</a>
<div class="ms-auto">
<button onclick="location.href='adminHome.php'" class="btn btn-outline-light me-2">Home</button>
<button onclick="location.href='logout.php'" class="btn btn-outline-danger text-light ">Logout</button>
</div>
</div>
</nav>
<div class="container mt-4">

    <div class="card shadow-lg p-4 mb-4">
        <h3>Add New Doctor</h3>
        <form method="post" class="row g-3 mt-2">
            <div class="col-md-6">
                <input type="text" name="doc_name" class="form-control" placeholder="Doctor Name" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="specialization" class="form-control" placeholder="Specialization" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="phone" class="form-control" placeholder="Phone" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="address" class="form-control" placeholder="Address" required>
            </div>
            <div class="col-12">
                <button type="submit" name="add" class="btn btn-primary w-100">Add Doctor</button>
            </div>
        </form>
    </div>

    <div class="card shadow-lg p-4">
        <h3>Existing Doctors</h3>

        <table class="table table-striped table-bordered mt-3">
            <tr class="table-dark">
                <th>Sl No</th>
                <th>Name</th>
                <th>Specialization</th>
                <th>Phone</th>
                <th>Address</th>
                <th class="text-center">Actions</th>
            </tr>

            <?php
            $i=1;
            while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= $row['doc_name'] ?></td>
                <td><?= $row['specialization'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['address'] ?></td>
                <td class="text-center">
                    <a href="updateDoctor.php?doc_id=<?= $row['doc_id'] ?>" class="btn btn-warning btn-sm me-2">Edit</a>
                    <a href="doctors.php?delete=<?= $row['doc_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this doctor?')">Delete</a>
                </td>
            </tr>
            <?php $i++; } ?>
        </table>

    </div>

</div>

</body>
</html>
