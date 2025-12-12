<?php
session_start();
include "db.php";

if (!isset($_GET['doc_id'])) {
    header("Location: book.php");
    exit();
}

$doc_id = $_GET['doc_id'];


$stmtDoc = $conn->prepare("SELECT * FROM doctors WHERE doc_id=?");
$stmtDoc->bind_param("i", $doc_id);
$stmtDoc->execute();
$doctor = $stmtDoc->get_result()->fetch_assoc();

if (!$doctor) {
    echo "<script>alert('Doctor not found'); window.location.href='book.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['patient_name'];
    $phone   = $_POST['patient_phone'];
    $address = $_POST['patient_address'];
    $date    = $_POST['ap_date'];

 
    $stmtCheck = $conn->prepare("SELECT patient_id, patient_address FROM patients WHERE patient_name=? AND patient_phone=?");
    $stmtCheck->bind_param("ss", $name, $phone);
    $stmtCheck->execute();
    $resCheck = $stmtCheck->get_result();

    if ($resCheck->num_rows === 1) {
        $patient = $resCheck->fetch_assoc();
        $patient_id = $patient['patient_id'];
        if(empty($address)) {
            $address = $patient['patient_address'];
        }
    } else {

        $stmtIns = $conn->prepare("INSERT INTO patients (patient_name, patient_phone, patient_address) VALUES (?, ?, ?)");
        $stmtIns->bind_param("sss", $name, $phone, $address);
        $stmtIns->execute();
        $patient_id = $stmtIns->insert_id;
    }

   
    $stmtToken = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE doc_id=? AND date=?");
    $stmtToken->bind_param("is", $doc_id, $date);
    $stmtToken->execute();
    $tokenResult = $stmtToken->get_result()->fetch_assoc();
    $token_no = $tokenResult['total'] + 1;

    
    $stmtAppt = $conn->prepare("INSERT INTO appointments (patient_id, doc_id, date, token_no) VALUES (?, ?, ?, ?)");
    $stmtAppt->bind_param("iisi", $patient_id, $doc_id, $date, $token_no);
    if ($stmtAppt->execute()) {
        echo "<div style='max-width:500px; margin:50px auto; text-align:center; padding:20px; box-shadow:0 4px 15px rgba(0,0,0,0.2); border-radius:10px; background-color:#fff;'>
        <h3 style='margin-bottom:20px;'>Appointment Confirmed</h3>
        <p style='margin:5px 0;'><strong>Doctor:</strong> {$doctor['doc_name']}</p>
        <p style='margin:5px 0;'><strong>Specialization:</strong> {$doctor['specialization']}</p>
        <p style='margin:5px 0;'><strong>Date:</strong> {$date}</p>
        <p style='margin:5px 0;'><strong>Token Number:</strong> {$token_no}</p>
        <a href='book.php' style='display:inline-block; margin:10px 5px 0 0; padding:10px 20px; background-color:#0d6efd; color:#fff; text-decoration:none; border-radius:5px;'>Book Again</a>
        <a href='index.html' style='display:inline-block; margin:10px 0 0 0; padding:10px 20px; background-color:#6c757d; color:#fff; text-decoration:none; border-radius:5px;'>Home</a>
      </div>";

        exit();
    } else {
        echo "<script>alert('Failed to book appointment'); window.location.href='book.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment </title>
    <link rel="stylesheet" href="css/book.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark p-3">
        <div class="container-fluid">
        <a class="navbar-brand fs-3 fw-bold">Booking Appointment</a>
        <div class="ms-auto">
        <button onclick="location.href='index.html'" class="btn btn-outline-light me-2">Home</button>
        <button onclick="location.href='hasAppointment.php'" class="btn btn-light">Check Appointment</button>
        </div>
        </div>
        </nav>
<div class="bg-section">
    <div class="bg-overlay">
        <div class="container mt-4" style="max-width:600px;">
            <div class="card shadow-lg p-3">
                <h3 class="mb-3">Book Appointment with <?= $doctor['doc_name'] ?></h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="patient_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="patient_phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="patient_address" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Appointment Date</label>
                        <input type="date" name="ap_date" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Book Token</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
