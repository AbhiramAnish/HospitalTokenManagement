<?php
session_start();
include "../db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

if (isset($_GET['delete'])) {
    
    $getInfo = $conn->prepare("SELECT doc_id, date FROM appointments WHERE ap_id=?");
    $getInfo->bind_param("i", $_GET['delete']);
    $getInfo->execute();
    $info = $getInfo->get_result()->fetch_assoc();

    $doc_id = $info['doc_id'];
    $date   = $info['date'];

    
    $stmt = $conn->prepare("DELETE FROM appointments WHERE ap_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();

   
    $res = $conn->prepare("
        SELECT ap_id FROM appointments 
        WHERE doc_id=? AND date=? 
        ORDER BY ap_id ASC
    ");
    $res->bind_param("is", $doc_id, $date);
    $res->execute();
    $result = $res->get_result();

    $token = 1;
    while ($row = $result->fetch_assoc()) {
        $update = $conn->prepare("UPDATE appointments SET token_no=? WHERE ap_id=?");
        $update->bind_param("ii", $token, $row['ap_id']);
        $update->execute();
        $token++;
    }

    header("Location: appointments.php");
    exit();
}


$sql = "SELECT a.ap_id, a.date, a.token_no, 
               p.patient_name, d.doc_name, d.specialization
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN doctors d ON a.doc_id = d.doc_id";
$result = $conn->query($sql);


?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Appointments</title>
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark p-3">
<div class="container-fluid">
<a class="navbar-brand fs-3 fw-bold">Manage Appointments</a>
<div class="ms-auto">
    <button onclick="location.href='patients.php'" class="btn btn-outline-light me-2">Patients</button>
    <button onclick="location.href='doctors.php'" class="btn btn-outline-light me-2">Doctors</button>
<button onclick="location.href='adminHome.php'" class="btn btn-outline-light me-2">Home</button>
<button onclick="location.href='logout.php'" class="btn btn-outline-danger text-light ">Logout</button>

</div>
</div>
</nav>

<div class="container mt-4">
    <div class="card shadow-lg p-4">
        <h3>All Appointments</h3>
         
        <table class="table table-striped table-bordered mt-3">
            <tr class="table-dark">
                <th>Sl No</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date</th>
                <th>Token</th>
                <th class="text-center">Action</th>
            </tr>

            <?php 
            $i=1;
            while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= $row['patient_name'] ?></td>
                <td><?= $row['doc_name'] ?></td>
                <td><?= $row['specialization'] ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['token_no'] ?></td>
                <td class="text-center">
                    <a href="appointments.php?delete=<?= $row['ap_id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this appointment?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php $i++; } ?>
        </table>

    </div>
</div>

</body>
</html>
